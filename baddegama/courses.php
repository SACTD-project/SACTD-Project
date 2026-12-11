<?php
$pageTitle='Course Master';
require 'include/header.php';
bdg_require_admin();

$q=trim($_GET['q']??'');
$status=$_GET['status']??'active';
$where=['1=1'];$params=[];$bind='';
if($q!==''){
  $where[]='(course_no LIKE ? OR course_name LIKE ? OR category LIKE ?)';
  $v="%$q%";$params=[$v,$v,$v];$bind='sss';
}
if($status==='active' || $status==='inactive'){$where[]='status=?';$params[]=$status;$bind.='s';}
$sql='SELECT id,course_no,course_name,nvq_level,course_type,course_duration,status,category FROM course WHERE '.implode(' AND ',$where).' ORDER BY status DESC, course_name';
$s=$con->prepare($sql);if($bind)$s->bind_param($bind,...$params);$s->execute();$rows=$s->get_result();$items=[];while($r=$rows->fetch_assoc())$items[]=$r;$s->close();
$total=(int)$con->query("SELECT COUNT(*) c FROM course")->fetch_assoc()['c'];
$active=(int)$con->query("SELECT COUNT(*) c FROM course WHERE status='active'")->fetch_assoc()['c'];
?>
<div class="flex flex-wrap justify-between items-end gap-4 mb-5">
  <div><h1 class="text-3xl font-bold">Course Management</h1><p class="text-slate-500">All courses from the NVTI Baddegama course master.</p></div>
  <div class="flex gap-3"><div class="bg-white rounded-xl card px-4 py-3"><div class="text-xs text-slate-500">TOTAL</div><div class="text-2xl font-bold"><?=$total?></div></div><div class="bg-white rounded-xl card px-4 py-3"><div class="text-xs text-slate-500">ACTIVE</div><div class="text-2xl font-bold text-emerald-600"><?=$active?></div></div></div>
</div>
<div class="bg-white rounded-xl card p-4 mb-4">
<form method="get" class="grid md:grid-cols-[1fr_220px_auto_auto] gap-2 items-end">
<div><label class="text-xs font-semibold">Search Course</label><input name="q" value="<?=h($q)?>" class="w-full border rounded-lg p-2.5" placeholder="Course code, course name, category..."></div>
<div><label class="text-xs font-semibold">Status</label><select name="status" class="w-full border rounded-lg p-2.5"><option value="active" <?=$status==='active'?'selected':''?>>Active Courses</option><option value="inactive" <?=$status==='inactive'?'selected':''?>>Inactive Courses</option><option value="all" <?=$status==='all'?'selected':''?>>All Courses</option></select></div>
<button class="bg-indigo-600 text-white rounded-lg p-2.5 font-bold">Search</button><a href="courses.php" class="bg-slate-200 rounded-lg p-2.5 text-center font-bold">Clear</a>
</form></div>
<div class="bg-white rounded-xl card overflow-hidden">
<div class="px-4 py-3 border-b flex justify-between"><h2 class="font-bold">Course List</h2><span class="text-xs text-slate-500"><?=count($items)?> course(s)</span></div>
<div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-950 text-white"><tr><th class="p-3 text-left">#</th><th class="p-3 text-left">Course Code</th><th class="p-3 text-left">Course Name</th><th class="p-3">NVQ</th><th class="p-3">Type</th><th class="p-3">Duration</th><th class="p-3 text-left">Category</th><th class="p-3">Status</th></tr></thead><tbody>
<?php foreach($items as $i=>$r):?><tr class="border-t hover:bg-slate-50"><td class="p-3"><?=$i+1?></td><td class="p-3 font-semibold whitespace-nowrap"><?=h($r['course_no'])?></td><td class="p-3"><?=h($r['course_name'])?></td><td class="p-3 text-center">L<?=h($r['nvq_level'])?></td><td class="p-3 text-center"><?=h($r['course_type'])?></td><td class="p-3 text-center"><?=h($r['course_duration'])?> months</td><td class="p-3"><?=h($r['category'])?></td><td class="p-3 text-center"><span class="px-2 py-1 rounded-full text-xs <?=$r['status']==='active'?'bg-emerald-50 text-emerald-700':'bg-slate-100 text-slate-500'?>"><?=h(ucfirst($r['status']))?></span></td></tr><?php endforeach;?>
<?php if(!$items):?><tr><td colspan="8" class="p-10 text-center text-slate-500">No courses found.</td></tr><?php endif;?></tbody></table></div></div>
<?php require 'include/footer.php';
