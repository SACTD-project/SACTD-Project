<?php require '../include/auth.php';
$action=$_POST['action']??'';
if($action==='save'){
 $id=(int)($_POST['id']??0); $code=strtoupper(trim($_POST['lab_code']??'')); $name=trim($_POST['lab_name']??''); $location=trim($_POST['location']??''); $desc=trim($_POST['description']??'');
 if($code===''||$name===''){ header('Location: ../labs.php?error=Lab code and name are required'); exit; }
 if($id){$s=$con->prepare('UPDATE labs SET lab_code=?,lab_name=?,location=?,description=? WHERE id=?');$s->bind_param('ssssi',$code,$name,$location,$desc,$id);}else{$s=$con->prepare('INSERT INTO labs(lab_code,lab_name,location,description) VALUES(?,?,?,?)');$s->bind_param('ssss',$code,$name,$location,$desc);}
 if($s->execute()) header('Location: ../labs.php?msg=Lab saved successfully'); else header('Location: ../labs.php?error='.urlencode($con->errno==1062?'Lab code already exists.':$s->error)); exit;
}
if($action==='delete'){$id=(int)($_POST['id']??0);$s=$con->prepare('DELETE FROM labs WHERE id=?');$s->bind_param('i',$id);if($s->execute())header('Location: ../labs.php?msg=Lab deleted');else header('Location: ../labs.php?error=Cannot delete a lab that is used by equipment');exit;}
header('Location: ../labs.php');
