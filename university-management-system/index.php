<?php
session_start();
require 'config/database.php';
require 'includes/functions.php';
$pageTitle = 'Dashboard';
$stats = [
 ['Students', (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn(), 'bi-people', 'blue'],
 ['Teachers', (int)$pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn(), 'bi-person-workspace', 'purple'],
 ['Courses', (int)$pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn(), 'bi-journal-bookmark', 'orange'],
 ['Departments', (int)$pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn(), 'bi-diagram-3', 'green'],
];
$recent = $pdo->query("SELECT s.full_name, s.email, d.department_name, s.created_at FROM students s LEFT JOIN departments d ON d.id=s.department_id ORDER BY s.id DESC LIMIT 6")->fetchAll();
$fee = $pdo->query("SELECT COALESCE(SUM(total_fee),0) total, COALESCE(SUM(paid_fee),0) paid FROM fees")->fetch();
$pending = max(0, (float)$fee['total'] - (float)$fee['paid']);
require 'includes/header.php';
?>
<div class="welcome-card"><div><span class="welcome-tag">OVERVIEW</span><h2>Welcome back, Admin <span>✦</span></h2><p>Here’s what’s happening across your university today.</p></div><div class="welcome-art"><i class="bi bi-mortarboard-fill"></i><i class="bi bi-stars"></i></div></div>
<div class="row g-3 mb-4">
<?php foreach ($stats as [$label,$value,$icon,$color]): ?>
  <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-top"><span><?= e($label) ?></span><span class="stat-icon <?= $color ?>"><i class="bi <?= $icon ?>"></i></span></div><div class="stat-value"><?= number_format($value) ?></div><div class="stat-note"><span class="dot"></span> Current records</div></div></div>
<?php endforeach; ?>
</div>
<div class="row g-3">
  <div class="col-xl-8"><div class="panel h-100"><div class="panel-heading"><div><h3>Recently Added Students</h3><p>Latest student registrations</p></div><a class="btn btn-sm btn-soft" href="students.php">View all <i class="bi bi-arrow-right"></i></a></div>
  <div class="table-responsive"><table class="table align-middle data-table"><thead><tr><th>STUDENT</th><th>DEPARTMENT</th><th>EMAIL</th><th>ADDED</th></tr></thead><tbody>
  <?php if (!$recent): ?><tr><td colspan="4" class="empty-state">No students yet. Add your first student from Student Management.</td></tr><?php endif; ?>
  <?php foreach ($recent as $r): ?><tr><td><div class="person-cell"><span class="avatar avatar-row"><?= e(strtoupper(substr($r['full_name'],0,1))) ?></span><strong><?= e($r['full_name']) ?></strong></div></td><td><?= e($r['department_name'] ?? '—') ?></td><td class="muted-cell"><?= e($r['email']) ?></td><td class="muted-cell"><?= date('d M Y', strtotime($r['created_at'])) ?></td></tr><?php endforeach; ?>
  </tbody></table></div></div></div>
  <div class="col-xl-4"><div class="panel fee-panel"><div class="panel-heading"><div><h3>Fee Collection</h3><p>Overall payment summary</p></div><span class="stat-icon green"><i class="bi bi-wallet2"></i></span></div><div class="fee-total">Rs <?= number_format((float)$fee['paid'],2) ?></div><div class="muted-cell mb-3">Total fees received</div><div class="progress mb-2" style="height:9px"><div class="progress-bar" style="width:<?= $fee['total'] > 0 ? min(100, ((float)$fee['paid']/(float)$fee['total'])*100) : 0 ?>%"></div></div><div class="d-flex justify-content-between small muted-cell"><span>Collected</span><strong><?= $fee['total'] > 0 ? round(((float)$fee['paid']/(float)$fee['total'])*100) : 0 ?>%</strong></div><hr><div class="d-flex justify-content-between"><span class="muted-cell">Outstanding balance</span><strong>Rs <?= number_format($pending,2) ?></strong></div><a href="fees.php" class="btn btn-primary w-100 mt-4">Manage fee records</a></div></div>
</div>
<?php require 'includes/footer.php'; ?>
