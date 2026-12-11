<?php
$pageTitle='Instructor Course Assignment';
require 'include/header.php';
bdg_require_admin();

$message='';$error='';
$selectedStaff=trim($_GET['staff_id']??$_POST['staff_id']??'');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $staffId=trim($_POST['staff_id']??'');
  $selected=array_values(array_unique(array_filter(array_map('trim',$_POST['course_no']??[]))));
  $chk=$con->prepare("SELECT staff_id,first_name,last_name,position FROM staff WHERE staff_id=? AND status='active' AND (LOWER(position) LIKE '%instructor%') LIMIT 1");
  $chk->bind_param('s',$staffId);$chk->execute();$staff=$chk->get_result()->fetch_assoc();$chk->close();
  if(!$staff){$error='Please select a valid active Instructor or Senior Instructor.';}
  else {
    try{
      $con->begin_transaction();
      $off=$con->prepare("UPDATE instructor_courses SET status='inactive' WHERE staff_id=? AND status='active'");
      $off->bind_param('s',$staffId);$off->execute();$off->close();
      $ins=$con->prepare("INSERT INTO instructor_courses (staff_id,course_no,status) VALUES (?,?, 'active') ON DUPLICATE KEY UPDATE status='active', assigned_date=CURRENT_TIMESTAMP");
      foreach($selected as $courseNo){
        $cc=$con->prepare("SELECT course_no FROM course WHERE course_no=? AND status='active' LIMIT 1");
        $cc->bind_param('s',$courseNo);$cc->execute();$exists=$cc->get_result()->num_rows>0;$cc->close();
        if(!$exists) continue;
        $ins->bind_param('ss',$staffId,$courseNo);$ins->execute();
      }
      $ins->close();$con->commit();
      $selectedStaff=$staffId;$message='Course assignment updated successfully.';
    }catch(Throwable $e){$con->rollback();$error='Could not save the assignment.';}
  }
}

$staffRows=[];$r=$con->query("SELECT staff_id,service_id,first_name,last_name,position FROM staff WHERE status='active' AND LOWER(position) LIKE '%instructor%' ORDER BY first_name,last_name");while($x=$r->fetch_assoc())$staffRows[]=$x;
$courseRows=[];$r=$con->query("SELECT course_no,course_name,nvq_level FROM course WHERE status='active' ORDER BY course_name");while($x=$r->fetch_assoc())$courseRows[]=$x;
$current=[];
if($selectedStaff!==''){$s=$con->prepare("SELECT course_no FROM instructor_courses WHERE staff_id=? AND status='active'");$s->bind_param('s',$selectedStaff);$s->execute();$rr=$s->get_result();while($x=$rr->fetch_assoc())$current[]=$x['course_no'];$s->close();}
?>
<div class="mb-5"><h1 class="text-3xl font-bold">Instructor Course Assignment</h1><p class="text-slate-500">Assign one or more courses to each Instructor or Senior Instructor.</p></div>
<?php if($message):?><div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800"><?=h($message)?></div><?php endif;?>
<?php if($error):?><div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-800"><?=h($error)?></div><?php endif;?>
<div class="grid lg:grid-cols-[320px_1fr] gap-5">
<div class="bg-white rounded-xl card p-4 h-fit"><h2 class="font-bold mb-3">Select Instructor</h2><form method="get"><select name="staff_id" onchange="this.form.submit()" class="w-full border rounded-lg p-3"><option value="">-- Select Instructor --</option><?php foreach($staffRows as $st):?><option value="<?=h($st['staff_id'])?>" <?=$selectedStaff===$st['staff_id']?'selected':''?>><?=h(trim($st['first_name'].' '.$st['last_name']))?> — <?=h($st['position'])?></option><?php endforeach;?></select></form><?php if($selectedStaff!==''):?><div class="mt-4 p-3 rounded-lg bg-slate-50 text-sm"><div class="font-semibold"><?=h($selectedStaff)?></div><?php foreach($staffRows as $st) if($st['staff_id']===$selectedStaff):?><div><?=h($st['position'])?></div><div class="text-slate-500"><?=h($st['service_id'])?></div><?php endif;?></div><?php endif;?></div>
<div class="bg-white rounded-xl card p-5"><h2 class="font-bold text-lg mb-1">Assigned Courses</h2><p class="text-sm text-slate-500 mb-4">Select all courses this instructor is responsible for. Saving replaces the active assignment list for this instructor.</p>
<?php if($selectedStaff===''):?><div class="p-10 text-center text-slate-500">Select an Instructor to manage course assignments.</div><?php else:?><form method="post"><input type="hidden" name="staff_id" value="<?=h($selectedStaff)?>"><div class="grid sm:grid-cols-2 gap-2 max-h-[520px] overflow-y-auto pr-1"><?php foreach($courseRows as $c):?><label class="flex gap-3 items-start border rounded-lg p-3 hover:bg-slate-50"><input type="checkbox" name="course_no[]" value="<?=h($c['course_no'])?>" class="mt-1" <?=in_array($c['course_no'],$current,true)?'checked':''?>><span><b><?=h($c['course_name'])?></b><span class="block text-xs text-slate-500"><?=h($c['course_no'])?> • NVQ L<?=h($c['nvq_level'])?></span></span></label><?php endforeach;?></div><div class="mt-4 flex justify-end"><button class="bg-indigo-600 text-white font-bold px-5 py-2.5 rounded-lg">Save Course Assignments</button></div></form><?php endif;?></div></div>
<div class="bg-white rounded-xl card overflow-hidden mt-5"><div class="px-4 py-3 border-b"><h2 class="font-bold">Current Instructor Assignments</h2></div><div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-950 text-white"><tr><th class="p-3 text-left">Instructor</th><th class="p-3 text-left">Position</th><th class="p-3 text-left">Courses</th><th class="p-3">Count</th></tr></thead><tbody>
<?php foreach($staffRows as $st):$s=$con->prepare("SELECT c.course_no,c.course_name FROM instructor_courses ic JOIN course c ON c.course_no=ic.course_no WHERE ic.staff_id=? AND ic.status='active' ORDER BY c.course_name");$s->bind_param('s',$st['staff_id']);$s->execute();$rr=$s->get_result();$assigned=[];while($x=$rr->fetch_assoc())$assigned[]=$x;$s->close();?><tr class="border-t"><td class="p-3 font-semibold"><?=h(trim($st['first_name'].' '.$st['last_name']))?></td><td class="p-3"><?=h($st['position'])?></td><td class="p-3"><?php if($assigned):?><div class="flex flex-wrap gap-1"><?php foreach($assigned as $a):?><span class="px-2 py-1 bg-indigo-50 text-indigo-700 rounded text-xs"><?=h($a['course_name'])?></span><?php endforeach;?></div><?php else:?><span class="text-slate-400">Not assigned</span><?php endif;?></td><td class="p-3 text-center font-bold"><?=count($assigned)?></td></tr><?php endforeach;?></tbody></table></div></div>
<?php require 'include/footer.php';
