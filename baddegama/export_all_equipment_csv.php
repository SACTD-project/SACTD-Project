<?php
require 'include/auth.php';
require 'include/equipment_permission.php';
$staff=nvti_current_staff($con);
if(!$staff){http_response_code(403);exit('403 - Staff account could not be resolved.');}
if(!nvti_is_admin($staff)&&!nvti_is_instructor($staff)&&!nvti_is_office_manager($staff)){
    http_response_code(403);exit('403 - Equipment export is not available for this account.');
}
$where=[];$params=[];$bind='';
$scope=nvti_equipment_list_permission($con);
if($scope['where']!=='1=1'){$where[]=$scope['where'];$params=array_merge($params,$scope['params']);$bind.=$scope['bind'];}
$q=trim($_GET['q']??'');$labId=(int)($_GET['lab']??0);$typeId=(int)($_GET['type']??0);$status=trim($_GET['status']??'');
if($q!==''){$where[]='(e.itemno LIKE ? OR e.description_model LIKE ? OR e.ib_no LIKE ? OR e.serial_no LIKE ? OR e.location LIKE ? OR e.notes LIKE ?)';$x='%'.$q.'%';for($i=0;$i<6;$i++){$params[]=$x;$bind.='s';}}
if($labId>0){if(!nvti_is_admin($staff)&&!nvti_can_access_lab($con,$labId)){http_response_code(403);exit('403 - You do not have permission to export this laboratory.');}$where[]='e.lab_id=?';$params[]=$labId;$bind.='i';}
if($typeId>0){$where[]='e.equipment_type_id=?';$params[]=$typeId;$bind.='i';}
if($status!==''&&in_array($status,['Active','Under Maintenance','Damaged','Disposed','Missing'],true)){$where[]='e.status=?';$params[]=$status;$bind.='s';}
$w=$where?implode(' AND ',$where):'1=1';
$sql="SELECT e.itemno,l.lab_name,t.type_name,e.qty,e.description_model,e.ib_no,e.serial_no,e.hdd,e.ram,e.processor,e.location,e.purchase_date,e.warranty_expiry,e.status,e.notes FROM equipment e JOIN labs l ON l.id=e.lab_id JOIN equipment_types t ON t.id=e.equipment_type_id WHERE $w ORDER BY l.lab_name,e.itemno";
$s=$con->prepare($sql);if(!$s){http_response_code(500);exit('Database Error');}if($bind!=='')$s->bind_param($bind,...$params);$s->execute();$r=$s->get_result();
header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="NVTI-Baddegama-Equipment-Register-'.date('Y-m-d').'.csv"');header('Pragma: no-cache');header('Expires: 0');
$out=fopen('php://output','w');fprintf($out,chr(0xEF).chr(0xBB).chr(0xBF));
fputcsv($out,['Item No','Lab','Equipment Type','Quantity','Description / Model','IB No','Serial No','Storage','RAM','Processor','Location','Purchase Date','Warranty Expiry','Status','Notes']);
while($row=$r->fetch_assoc())fputcsv($out,[$row['itemno'],$row['lab_name'],$row['type_name'],(int)($row['qty']??1),$row['description_model'],$row['ib_no'],$row['serial_no'],$row['hdd'],$row['ram'],$row['processor'],$row['location'],$row['purchase_date'],$row['warranty_expiry'],$row['status'],$row['notes']]);
$s->close();fclose($out);exit;
?>