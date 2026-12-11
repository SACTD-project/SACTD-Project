<?php

/*
|--------------------------------------------------------------------------
| NVTI Baddegama Equipment Management Session
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {

    session_name('BDG_EQUIPMENT_SESSION');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/baddegama',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

if (
    !empty($_SESSION['bdg_user_id']) &&
    !empty($_SESSION['bdg_role']) &&
    in_array($_SESSION['bdg_role'], ['admin', 'instructor', 'office_manager'], true)
) {
    header('Location: /baddegama/dashboard.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| Clear incomplete/old equipment session
|--------------------------------------------------------------------------
*/
if (
    !empty($_SESSION['bdg_user_id']) &&
    empty($_SESSION['bdg_role'])
) {
    unset(
        $_SESSION['bdg_user_id'],
        $_SESSION['bdg_staff_id'],
        $_SESSION['bdg_role'],
        $_SESSION['bdg_name'],
        $_SESSION['bdg_position']
    );
}


require_once __DIR__.'/../include/connection.php';

function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$error=$_GET['error']??'';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $login=trim($_POST['login']??'');
  $password=(string)($_POST['password']??'');

  /*
   * 1. Main Admin table
   *    The existing NVTI system already stores admin accounts here.
   *    Example: serviceid 1119 / username Ravi.
   */
  $adminStmt=$con->prepare("SELECT username,email,password,serviceid,type FROM admin WHERE (username=? OR serviceid=? OR email=?) AND type='admin' LIMIT 1");
  $adminStmt->bind_param('sss',$login,$login,$login);
  $adminStmt->execute();
  $admin=$adminStmt->get_result()->fetch_assoc();
  $adminStmt->close();

  if($admin && password_verify($password,(string)$admin['password'])){
    session_regenerate_id(true);
    $_SESSION['bdg_user_id']='ADMIN-'.$admin['serviceid'];
    $_SESSION['bdg_staff_id']=$admin['serviceid'];
    $_SESSION['bdg_role']='admin';
    $_SESSION['bdg_name']=$admin['username'];
    $_SESSION['bdg_position']='Admin Staff';
    header('Location: /baddegama/dashboard.php');
    exit;
  }

  /*
   * 2. Staff / Instructor table
   *    Instructors and Senior Instructors are restricted to their
   *    assigned course equipment.
   */
  $s=$con->prepare("SELECT id,staff_id,service_id,first_name,last_name,email,password,position,type,status FROM staff WHERE status='active' AND (staff_id=? OR service_id=? OR email=?) LIMIT 1");
  $s->bind_param('sss',$login,$login,$login);
  $s->execute();
  $u=$s->get_result()->fetch_assoc();
  $s->close();

  if($u && password_verify($password,(string)$u['password'])){
    $pos=strtolower((string)$u['position']);
    $type=strtolower(trim((string)$u['type']));
    $isAdmin=$type==='admin';
    $isInstructor=(str_contains($pos,'instructor'));
    $isOfficeManager=(str_contains($pos,'management assistant') || str_contains($pos,'assistant instructor'));

    if(!$isAdmin && !$isInstructor && !$isOfficeManager){
      $error='This account is not authorized for Equipment Management.';
    } else {
      if($isInstructor && !$isAdmin && !$isOfficeManager){
        $c=$con->prepare("SELECT COUNT(*) c FROM instructor_courses WHERE staff_id=? AND status='active'");
        $c->bind_param('s',$u['staff_id']);
        $c->execute();
        $has=(int)$c->get_result()->fetch_assoc()['c']>0;
        $c->close();

        if(!$has){
          $error='No active course has been assigned to this instructor.';
        }
      }

      if($error===''){
        session_regenerate_id(true);
        $_SESSION['bdg_user_id']=$u['id'];
        $_SESSION['bdg_staff_id']=$u['staff_id'];
        $_SESSION['bdg_role']=$isAdmin?'admin':($isOfficeManager && !$isInstructor?'office_manager':'instructor');
        $_SESSION['bdg_name']=trim($u['first_name'].' '.$u['last_name']);
        $_SESSION['bdg_position']=$u['position'];
        header('Location: /baddegama/dashboard.php');
        exit;
      }
    }
  } else {
    $error='Invalid Staff ID / Service ID / Email or password.';
  }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>NVTI Baddegama Equipment Login</title><script src="https://cdn.tailwindcss.com"></script></head><body class="min-h-screen bg-slate-100 flex items-center justify-center p-4"><div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-7"><div class="text-center mb-7"><h1 class="text-2xl font-bold text-slate-900">NVTI Baddegama</h1><p class="text-emerald-600 font-semibold">Equipment Management</p><p class="text-sm text-slate-500 mt-2">Staff / Instructor Login</p></div><?php if($error):?><div class="mb-4 p-3 rounded-lg bg-red-50 text-red-700 border border-red-200"><?=h($error)?></div><?php endif;?><form method="post" class="space-y-4"><div><label class="font-semibold text-sm">Staff ID / Service ID / Email</label><input name="login" required class="mt-1 w-full border rounded-lg p-3"></div><div><label class="font-semibold text-sm">Password</label><input type="password" name="password" required class="mt-1 w-full border rounded-lg p-3"></div><button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg p-3">Login</button></form><div class="text-xs text-slate-500 mt-5 text-center">Admin staff have full access. Instructors and Senior Instructors are limited to their assigned course equipment.</div></div></body></html>
