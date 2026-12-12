<?php
// Shared CRUD page for simple reference modules: departments, teachers and courses.
session_start(); require 'config/database.php'; require 'includes/functions.php'; verify_csrf();
$modules=[
 'departments'=>['title'=>'Departments','table'=>'departments','fields'=>['department_name'=>'Department name','hod_name'=>'Head of department'],'columns'=>['department_name'=>'Department','hod_name'=>'Head of department']],
 'teachers'=>['title'=>'Teachers','table'=>'teachers','fields'=>['full_name'=>'Teacher name','email'=>'Email','phone'=>'Phone','designation'=>'Designation'],'columns'=>['full_name'=>'Teacher','email'=>'Email','phone'=>'Phone','designation'=>'Designation']],
 'courses'=>['title'=>'Courses','table'=>'courses','fields'=>['course_name'=>'Course name','course_code'=>'Course code','credit_hours'=>'Credit hours'],'columns'=>['course_name'=>'Course','course_code'=>'Code','credit_hours'=>'Credit hours']]
];
$key=$_GET['module']??'departments'; if(!isset($modules[$key])) { http_response_code(404); exit('Module not found'); } $m=$modules[$key]; $pageTitle=$m['title'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(post('action')==='delete'){ $q=$pdo->prepare("DELETE FROM {$m['table']} WHERE id=?"); $q->execute([(int)post('id')]); flash('success','Record deleted.'); redirect("manage.php?module=$key"); }
 if(post('action')==='save'){
  $id=(int)post('id'); $vals=[]; foreach($m['fields'] as $field=>$label) $vals[$field]=post($field);
  $cols=array_keys($vals);
  if($id){$sets=implode(',',array_map(fn($c)=>"$c=?", $cols));$q=$pdo->prepare("UPDATE {$m['table']} SET $sets WHERE id=?");$q->execute([...array_values($vals),$id]);}
  else{$marks=implode(',',array_fill(0,count($cols),'?'));$q=$pdo->prepare("INSERT INTO {$m['table']} (".implode(',',$cols).") VALUES ($marks)");$q->execute(array_values($vals));}
  flash('success','Record saved successfully.'); redirect("manage.php?module=$key");
 }
}
$edit=null;if(isset($_GET['edit'])){$q=$pdo->prepare("SELECT * FROM {$m['table']} WHERE id=?");$q->execute([(int)$_GET['edit']]);$edit=$q->fetch();}
$rows=$pdo->query("SELECT * FROM {$m['table']} ORDER BY id DESC")->fetchAll();
require 'includes/header.php';
?>
<div class="content-toolbar"><div><h2><?= e($m['title']) ?> Directory</h2><p>Create and maintain <?= strtolower(e($m['title'])) ?> records.</p></div><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#recordModal"><i class="bi bi-plus-lg me-1"></i> Add <?= e(rtrim($m['title'],'s')) ?></button></div>
<div class="panel"><div class="table-responsive"><table class="table align-middle data-table"><thead><tr><?php foreach($m['columns'] as $label): ?><th><?= e(strtoupper($label)) ?></th><?php endforeach; ?><th class="text-end">ACTIONS</th></tr></thead><tbody>
<?php if(!$rows): ?><tr><td colspan="<?= count($m['columns'])+1 ?>" class="empty-state">No records yet. Add your first record.</td></tr><?php endif; ?>
<?php foreach($rows as $r): ?><tr><?php foreach($m['columns'] as $field=>$label): ?><td><?= e((string)($r[$field]??'—')) ?></td><?php endforeach; ?><td class="text-end"><a class="btn btn-sm btn-light" href="?module=<?= e($key) ?>&edit=<?= $r['id'] ?>"><i class="bi bi-pencil"></i></a> <form class="d-inline" method="post" onsubmit="return confirm('Delete this record?')"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?>
</tbody></table></div><div class="table-foot">Total: <?= count($rows) ?> record(s)</div></div>
<div class="modal fade" id="recordModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form method="post"><div class="modal-header"><h5 class="modal-title"><?= $edit?'Edit':'Add' ?> <?= e($m['title']) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>"><?php foreach($m['fields'] as $field=>$label): ?><div class="mb-3"><label class="form-label"><?= e($label) ?></label><input class="form-control" name="<?= e($field) ?>" value="<?= e($edit[$field]??'') ?>" <?= $field==='credit_hours'?'type="number" min="1" max="10"':'type="text"' ?>></div><?php endforeach; ?></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save Record</button></div></form></div></div></div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>new bootstrap.Modal(document.getElementById('recordModal')).show());</script><?php endif; ?>
<?php require 'includes/footer.php'; ?>
