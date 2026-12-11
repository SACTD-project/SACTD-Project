<?php require '../include/auth.php';
$action=$_POST['action']??'';
if($action==='save'){
 $id=(int)($_POST['id']??0);$code=strtoupper(trim($_POST['type_code']??''));$name=trim($_POST['type_name']??'');$desc=trim($_POST['description']??'');
 if($code===''||$name===''){header('Location: ../equipment_types.php?error=Type code and name are required');exit;}
 if($id){$s=$con->prepare('UPDATE equipment_types SET type_code=?,type_name=?,description=? WHERE id=?');$s->bind_param('sssi',$code,$name,$desc,$id);}else{$s=$con->prepare('INSERT INTO equipment_types(type_code,type_name,description) VALUES(?,?,?)');$s->bind_param('sss',$code,$name,$desc);}
 if($s->execute())header('Location: ../equipment_types.php?msg=Equipment type saved');else header('Location: ../equipment_types.php?error='.urlencode($con->errno==1062?'Type code already exists.':$s->error));exit;
}
if($action==='delete'){$id=(int)($_POST['id']??0);$s=$con->prepare('DELETE FROM equipment_types WHERE id=?');$s->bind_param('i',$id);if($s->execute())header('Location: ../equipment_types.php?msg=Type deleted');else header('Location: ../equipment_types.php?error=Cannot delete a type used by equipment');exit;}
header('Location: ../equipment_types.php');
