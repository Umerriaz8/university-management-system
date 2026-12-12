<?php
session_start(); require 'config/database.php'; require 'includes/functions.php'; verify_csrf();
$pageTitle='Students';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $action=post('action');
  if ($action==='delete') { $stmt=$pdo->prepare("DELETE FROM students WHERE id=?"); $stmt->execute([(int)post('id')]); flash('success','Student deleted.'); redirect('students.php'); }
  if ($action==='save') {
    $id=(int)post('id'); $name=post('full_name'); $email=post('email'); $dept=post('department_id') ?: null;
    if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) { flash('danger','Enter a valid name and email address.'); redirect('students.php'); }
    try {
      if ($id) { $q=$pdo->prepare("UPDATE students SET full_name=?,email=?,phone=?,gender=?,department_id=?,admission_date=? WHERE id=?"); $q->execute([$name,$email,post('phone'),post('gender'),$dept,post('admission_date') ?: null,$id]); }
      else { $q=$pdo->prepare("INSERT INTO students(full_name,email,phone,gender,department_id,admission_date) VALUES(?,?,?,?,?,?)"); $q->execute([$name,$email,post('phone'),post('gender'),$dept,post('admission_date') ?: null]); }
      flash('success','Student record saved successfully.');
    } catch (PDOException $e) { flash('danger','Could not save. The email may already exist.'); }
    redirect('students.php');
  }
}
$edit=null; if(isset($_GET['edit'])) { $q=$pdo->prepare("SELECT * FROM students WHERE id=?"); $q->execute([(int)$_GET['edit']]); $edit=$q->fetch(); }
$departments=$pdo->query("SELECT id,department_name FROM departments ORDER BY department_name")->fetchAll();
$search=trim($_GET['q']??''); $sql="SELECT s.*,d.department_name FROM students s LEFT JOIN departments d ON d.id=s.department_id"; $params=[];
if($search!==''){ $sql.=" WHERE s.full_name LIKE ? OR s.email LIKE ? OR d.department_name LIKE ?"; $like="%$search%"; $params=[$like,$like,$like]; }
$sql.=" ORDER BY s.id DESC"; $q=$pdo->prepare($sql); $q->execute($params); $rows=$q->fetchAll();
require 'includes/header.php';
?>
<div class="content-toolbar"><div><h2>Student Directory</h2><p>Manage student profiles and admission information.</p></div><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal"><i class="bi bi-plus-lg me-1"></i> Add Student</button></div>
<div class="panel"><form class="search-bar mb-3" method="get"><div class="search-wrap"><i class="bi bi-search"></i><input name="q" value="<?= e($search) ?>" placeholder="Search by name, email or department..."></div><button class="btn btn-outline-secondary">Search</button><?php if($search): ?><a class="btn btn-light" href="students.php">Clear</a><?php endif; ?></form>
<div class="table-responsive"><table class="table align-middle data-table"><thead><tr><th>STUDENT</th><th>PHONE</th><th>DEPARTMENT</th><th>GENDER</th><th>ADMISSION</th><th class="text-end">ACTIONS</th></tr></thead><tbody>
<?php if(!$rows): ?><tr><td colspan="6" class="empty-state">No student records found.</td></tr><?php endif; ?>
<?php foreach($rows as $r): ?><tr><td><div class="person-cell"><span class="avatar avatar-row"><?= e(strtoupper(substr($r['full_name'],0,1))) ?></span><div><strong><?= e($r['full_name']) ?></strong><small><?= e($r['email']) ?></small></div></div></td><td><?= e($r['phone']??'—') ?></td><td><?= e($r['department_name']??'—') ?></td><td><?= e($r['gender']??'—') ?></td><td><?= $r['admission_date'] ? date('d M Y',strtotime($r['admission_date'])) : '—' ?></td><td class="text-end"><a class="btn btn-sm btn-light" href="?edit=<?= $r['id'] ?>"><i class="bi bi-pencil"></i></a> <form class="d-inline" method="post" onsubmit="return confirm('Delete this student?')"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?>
</tbody></table></div><div class="table-foot">Showing <?= count($rows) ?> student record(s)</div></div>
<div class="modal fade" id="studentModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form method="post"><div class="modal-header"><h5 class="modal-title"><?= $edit?'Edit Student':'Add New Student' ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>"><div class="mb-3"><label class="form-label">Full name *</label><input class="form-control" name="full_name" required value="<?= e($edit['full_name']??'') ?>"></div><div class="mb-3"><label class="form-label">Email *</label><input class="form-control" type="email" name="email" required value="<?= e($edit['email']??'') ?>"></div><div class="row"><div class="col-md-6 mb-3"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($edit['phone']??'') ?>"></div><div class="col-md-6 mb-3"><label class="form-label">Gender</label><select class="form-select" name="gender"><option value="">Select</option><?php foreach(['Male','Female','Other'] as $g): ?><option <?= ($edit['gender']??'')===$g?'selected':'' ?>><?= $g ?></option><?php endforeach; ?></select></div></div><div class="mb-3"><label class="form-label">Department</label><select class="form-select" name="department_id"><option value="">Unassigned</option><?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>" <?= (string)($edit['department_id']??'')===(string)$d['id']?'selected':'' ?>><?= e($d['department_name']) ?></option><?php endforeach; ?></select></div><div><label class="form-label">Admission date</label><input class="form-control" type="date" name="admission_date" value="<?= e($edit['admission_date']??'') ?>"></div></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save Student</button></div></form></div></div></div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>new bootstrap.Modal(document.getElementById('studentModal')).show());</script><?php endif; ?>
<?php require 'includes/footer.php'; ?>
