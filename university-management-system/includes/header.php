<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | UniAdmin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="index.php"><span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span><span>Uni<span class="brand-light">Admin</span></span></a>
    <div class="nav-label">MAIN MENU</div>
    <nav class="nav flex-column">
      <a class="side-link <?= $current === 'index.php' ? 'active' : '' ?>" href="index.php"><i class="bi bi-grid-1x2"></i> Dashboard</a>
      <a class="side-link <?= $current === 'students.php' ? 'active' : '' ?>" href="students.php"><i class="bi bi-people"></i> Students</a>
      <a class="side-link <?= $current === 'teachers.php' ? 'active' : '' ?>" href="teachers.php"><i class="bi bi-person-workspace"></i> Teachers</a>
      <a class="side-link <?= $current === 'departments.php' ? 'active' : '' ?>" href="departments.php"><i class="bi bi-diagram-3"></i> Departments</a>
      <a class="side-link <?= $current === 'courses.php' ? 'active' : '' ?>" href="courses.php"><i class="bi bi-journal-bookmark"></i> Courses</a>
      <a class="side-link <?= $current === 'enrollments.php' ? 'active' : '' ?>" href="enrollments.php"><i class="bi bi-clipboard-check"></i> Enrollments</a>
      <a class="side-link <?= $current === 'fees.php' ? 'active' : '' ?>" href="fees.php"><i class="bi bi-wallet2"></i> Fee Records</a>
      <a class="side-link <?= $current === 'attendance.php' ? 'active' : '' ?>" href="attendance.php"><i class="bi bi-calendar2-check"></i> Attendance</a>
    </nav>
    <div class="sidebar-bottom"><div class="admin-mini"><div class="avatar">AD</div><div><strong>Administrator</strong><small>System Manager</small></div><i class="bi bi-three-dots ms-auto"></i></div></div>
  </aside>
  <main class="main-content">
    <header class="topbar">
      <button class="btn icon-btn d-lg-none" id="menuToggle" aria-label="Toggle menu"><i class="bi bi-list"></i></button>
      <div><div class="eyebrow">UNIVERSITY MANAGEMENT</div><h1><?= e($pageTitle) ?></h1></div>
      <div class="top-actions"><span class="today d-none d-sm-inline"><i class="bi bi-calendar3"></i> <?= date('D, d M Y') ?></span><button class="btn icon-btn" title="Notifications"><i class="bi bi-bell"></i></button><div class="avatar avatar-top">AD</div></div>
    </header>
    <section class="page-body">
      <?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
        <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert"><?= e($f['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>
