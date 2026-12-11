<?php
/*
|--------------------------------------------------------------------------
| NVTI Equipment Permission Helper - STEP 6
|--------------------------------------------------------------------------
| Load AFTER include/auth.php.
|
| Rule:
|   Admin      -> all equipment
|   Instructor -> only equipment in labs assigned through instructor_labs
|
| The helper resolves the logged-in staff record without requiring one
| exact session variable name. It checks common session formats and then
| verifies the staff record from the database.
*/

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/* Recursively collect possible identity values from the current session. */
function nvti_session_candidates($value, $key = '') {
    $out = [];

    if (is_array($value)) {
        foreach ($value as $k => $v) {
            $out = array_merge($out, nvti_session_candidates($v, (string)$k));
        }
        return $out;
    }

    if (!is_string($value) && !is_numeric($value)) {
        return $out;
    }

    $value = trim((string)$value);

    if ($value === '') {
        return $out;
    }

    $keyLower = strtolower($key);

    if (
        preg_match('/^NVTI-\d{4}-\d+$/i', $value) ||
        strpos($keyLower, 'staff') !== false ||
        strpos($keyLower, 'email') !== false ||
        strpos($keyLower, 'username') !== false ||
        $keyLower === 'id'
    ) {
        $out[] = $value;
    }

    return $out;
}

/*
 * Return the authenticated staff record.
 * If your auth.php already uses $_SESSION['staff_id'], this will use it.
 */
function nvti_current_staff($con) {

    static $staff = null;
    static $loaded = false;

    if ($loaded) {
        return $staff;
    }

    $loaded = true;

    /*
     * The equipment login uses the bdg_* session namespace.  Admin users
     * are authenticated from the existing `admin` table, so there may be
     * no matching row in `staff`.  Resolve that session first and return a
     * small normalized staff-like record.
     */
    if (($_SESSION['bdg_role'] ?? '') === 'admin') {
        $sid = trim((string)($_SESSION['bdg_staff_id'] ?? ''));
        $name = trim((string)($_SESSION['bdg_name'] ?? 'Admin'));
        $parts = preg_split('/\s+/', $name, 2);
        $staff = [
            'id' => 0,
            'staff_id' => $sid,
            'first_name' => $parts[0] ?? 'Admin',
            'last_name' => $parts[1] ?? '',
            'email' => '',
            'position' => 'Admin Staff',
            'type' => 'admin',
            'status' => 'active'
        ];
        return $staff;
    }

    $candidates = nvti_session_candidates($_SESSION);

    /* Prefer explicit staff_id values. */
    $ordered = [];

    $explicit = [
        $_SESSION['bdg_staff_id'] ?? null,
        $_SESSION['staff_id'] ?? null,
        $_SESSION['user']['staff_id'] ?? null,
        $_SESSION['user']['staffId'] ?? null,
        $_SESSION['staff']['staff_id'] ?? null,
        $_SESSION['staffId'] ?? null
    ];

    foreach ($explicit as $v) {
        if ($v !== null && trim((string)$v) !== '') {
            $ordered[] = trim((string)$v);
        }
    }

    foreach ($candidates as $v) {
        if (!in_array($v, $ordered, true)) {
            $ordered[] = $v;
        }
    }

    foreach ($ordered as $candidate) {

        /* Staff ID */
        $stmt = $con->prepare("
            SELECT id, staff_id, first_name, last_name,
                   email, position, type, status
            FROM staff
            WHERE staff_id = ?
              AND status = 'active'
            LIMIT 1
        ");

        if ($stmt) {
            $stmt->bind_param('s', $candidate);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($row) {
                $staff = $row;
                return $staff;
            }
        }

        /* Numeric staff table ID */
        if (ctype_digit($candidate)) {
            $numericId = (int)$candidate;

            $stmt = $con->prepare("
                SELECT id, staff_id, first_name, last_name,
                       email, position, type, status
                FROM staff
                WHERE id = ?
                  AND status = 'active'
                LIMIT 1
            ");

            if ($stmt) {
                $stmt->bind_param('i', $numericId);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if ($row) {
                    $staff = $row;
                    return $staff;
                }
            }
        }

        /* Email */
        if (filter_var($candidate, FILTER_VALIDATE_EMAIL)) {

            $stmt = $con->prepare("
                SELECT id, staff_id, first_name, last_name,
                       email, position, type, status
                FROM staff
                WHERE email = ?
                  AND status = 'active'
                LIMIT 1
            ");

            if ($stmt) {
                $stmt->bind_param('s', $candidate);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if ($row) {
                    $staff = $row;
                    return $staff;
                }
            }
        }
    }

    return null;
}

/*
 * Current role:
 * - Existing system marks some users with type='admin'.
 * - Administrative positions are also treated as admin.
 *
 * IMPORTANT:
 * If you want Senior Instructor to be instructor-only,
 * remove 'Senior Instructor' from the list below.
 */
function nvti_is_admin($staff) {

    if (!$staff) {
        return false;
    }

    $type = strtolower(trim((string)($staff['type'] ?? '')));
    $position = strtolower(trim((string)($staff['position'] ?? '')));

    $adminPositions = [
        'training officer',
        'assistant director',
        'deputy director',
        'finance officer',
        'testing officer',
        'admin staff',
        'administrator'
    ];

    if ($type === 'admin') {
        return true;
    }

    return in_array($position, $adminPositions, true);
}

function nvti_require_admin($con) {

    $staff = nvti_current_staff($con);

    if (!$staff || !nvti_is_admin($staff)) {
        http_response_code(403);
        die('403 - Administrator access required.');
    }

    return $staff;
}

function nvti_is_instructor($staff) {
    if (!$staff) return false;
    $position = strtolower(trim((string)($staff['position'] ?? '')));
    $type = strtolower(trim((string)($staff['type'] ?? '')));
    if (strpos($position, 'instructor') !== false) return true;
    return in_array($type, ['instructor', 'senior instructor'], true);
}

function nvti_is_office_manager($staff) {
    if (!$staff) return false;
    $position=strtolower(trim((string)($staff['position']??'')));
    return strpos($position,'management assistant')!==false
        || strpos($position,'assistant instructor')!==false;
}
function nvti_office_scope_schema_available($con) {
    static $ok=null;
    if($ok!==null) return $ok;
    $ok=true;
    foreach(['offices','staff_offices'] as $t){
        $safe=$con->real_escape_string($t);
        $r=$con->query("SHOW TABLES LIKE '$safe'");
        if(!$r || !$r->num_rows){$ok=false;break;}
        $r->free();
    }
    if($ok){
        $r=$con->query("SHOW COLUMNS FROM equipment LIKE 'office_id'");
        $ok=($r && $r->num_rows>0);
        if($r)$r->free();
    }
    return $ok;
}
function nvti_can_access_office($con,$officeId) {
    $officeId=(int)$officeId; if($officeId<1)return false;
    $staff=nvti_current_staff($con);
    if(!$staff)return false;
    if(nvti_is_admin($staff))return true;
    if(!nvti_is_office_manager($staff) || !nvti_office_scope_schema_available($con))return false;
    $s=$con->prepare("SELECT so.id FROM staff_offices so
        INNER JOIN offices o ON o.id=so.office_id AND o.status='Active'
        WHERE so.staff_id=? AND so.office_id=? AND so.status='active' LIMIT 1");
    if(!$s)return false;
    $sid=(string)$staff['staff_id']; $s->bind_param('si',$sid,$officeId);
    $s->execute(); $ok=$s->get_result()->num_rows>0; $s->close(); return $ok;
}


/*
 * Check whether current user can access one equipment ID.
 */
function nvti_can_access_equipment($con,$equipmentId) {
    $equipmentId=(int)$equipmentId;
    if($equipmentId<1)return false;
    $staff=nvti_current_staff($con);
    if(!$staff)return false;
    if(nvti_is_admin($staff))return true;
    $sid=(string)$staff['staff_id'];

    if(nvti_is_instructor($staff)){
        $s=$con->prepare("SELECT e.id FROM equipment e
            INNER JOIN instructor_labs il ON il.lab_id=e.lab_id
              AND il.staff_id=? AND il.status='active'
            WHERE e.id=? LIMIT 1");
        if($s){$s->bind_param('si',$sid,$equipmentId);$s->execute();
            $ok=$s->get_result()->num_rows>0;$s->close();if($ok)return true;}
    }
    if(nvti_is_office_manager($staff) && nvti_office_scope_schema_available($con)){
        $s=$con->prepare("SELECT e.id FROM equipment e
            INNER JOIN staff_offices so ON so.office_id=e.office_id
              AND so.staff_id=? AND so.status='active'
            INNER JOIN offices o ON o.id=e.office_id AND o.status='Active'
            WHERE e.id=? LIMIT 1");
        if($s){$s->bind_param('si',$sid,$equipmentId);$s->execute();
            $ok=$s->get_result()->num_rows>0;$s->close();if($ok)return true;}
    }
    return false;
}


/*
 * Restrict a single equipment record.
 */
function nvti_require_equipment_access($con, $equipmentId) {

    if (!nvti_can_access_equipment($con, $equipmentId)) {

        http_response_code(403);

        die("
            <div style=\"
                font-family:Arial,sans-serif;
                max-width:650px;
                margin:80px auto;
                padding:35px;
                text-align:center;
                border:1px solid #fecaca;
                border-radius:16px;
                background:#fff1f2;
                color:#991b1b;
            \">
                <h2>403 - Access Denied</h2>
                <p>
                    You do not have permission to access this equipment.
                </p>
                <p style=\"font-size:13px;color:#64748b\">
                    Instructor equipment access is limited to your assigned laboratory.
                </p>
                <a href=\"javascript:history.back()\"
                   style=\"
                    display:inline-block;
                    margin-top:15px;
                    padding:10px 18px;
                    background:#0f172a;
                    color:#fff;
                    border-radius:8px;
                    text-decoration:none;
                   \">
                    Go Back
                </a>
            </div>
        ");
    }
}

/*
 * SQL fragment for list pages.
 *
 * Returns:
 *   [] for admin
 *   ["INNER JOIN instructor_labs ...", params, bind]
 *
 * Usage:
 *   $permission = nvti_equipment_list_permission($con);
 *   $sql .= $permission['join'];
 *   $where[] = $permission['where'];
 *   ...
 */
function nvti_equipment_list_permission($con) {
    $staff=nvti_current_staff($con);
    if(!$staff)return ['join'=>'','where'=>'1=0','params'=>[],'bind'=>''];
    if(nvti_is_admin($staff))return ['join'=>'','where'=>'1=1','params'=>[],'bind'=>''];

    $c=[];$p=[];$b='';$sid=(string)$staff['staff_id'];
    if(nvti_is_instructor($staff)){
        $c[]="EXISTS(SELECT 1 FROM instructor_labs ilp
            WHERE ilp.staff_id=? AND ilp.lab_id=e.lab_id AND ilp.status='active')";
        $p[]=$sid;$b.='s';
    }
    if(nvti_is_office_manager($staff) && nvti_office_scope_schema_available($con)){
        $c[]="EXISTS(SELECT 1 FROM staff_offices sop
            INNER JOIN offices op ON op.id=sop.office_id AND op.status='Active'
            WHERE sop.staff_id=? AND sop.office_id=e.office_id AND sop.status='active')";
        $p[]=$sid;$b.='s';
    }
    if(!$c)return ['join'=>'','where'=>'1=0','params'=>[],'bind'=>''];
    return ['join'=>'','where'=>'('.implode(' OR ',$c).')','params'=>$p,'bind'=>$b];
}



/*
 * Check whether a lab can be assigned/used by the current user.
 * Admin can use every active lab.
 * Instructor can use only labs assigned to them.
 */
function nvti_can_access_lab($con, $labId) {
    $labId=(int)$labId;
    if ($labId<1) return false;
    $staff=nvti_current_staff($con);
    if (!$staff) return false;
    if (nvti_is_admin($staff)) return true;
    if (!nvti_is_instructor($staff)) return false;
    $sid=$staff['staff_id'];
    $stmt=$con->prepare("SELECT l.id
                         FROM labs l
                         INNER JOIN instructor_labs il
                                 ON il.lab_id=l.id
                                AND il.staff_id=?
                                AND il.status='active'
                         WHERE l.id=?
                           AND l.status='Active'
                         LIMIT 1");
    if (!$stmt) return false;
    $stmt->bind_param('si',$sid,$labId); $stmt->execute();
    $ok=$stmt->get_result()->num_rows>0; $stmt->close();
    return $ok;
}


function nvti_require_lab_access($con, $labId) {

    if (!nvti_can_access_lab($con, $labId)) {
        http_response_code(403);
        die('403 - You do not have permission to use this laboratory.');
    }
}
?>
