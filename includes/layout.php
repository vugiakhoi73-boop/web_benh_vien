<?php
// includes/layout.php
// Usage: require this file after setting $pageTitle, $activePage, $sidebarRole
// Then call layout_end() at the bottom

$u    = me();
$role = $u['role'] ?? 'patient';
$name = $u['name'] ?? 'User';

$menus = [
  'admin' => [
    'Tổng quan' => [
      ['dashboard',  '📊', 'Dashboard',        'pages/admin/dashboard.php'],
    ],
    'Quản lý' => [
      ['users',      '👥', 'Người dùng',        'pages/admin/users.php'],
      ['medicines',  '💊', 'Kho thuốc',         'pages/admin/medicines.php'],
      ['categories', '🗂️', 'Danh mục',          'pages/admin/categories.php'],
    ],
    'Tài chính' => [
      ['invoices',   '💰', 'Hóa đơn',           'pages/admin/invoices.php'],
      ['reports',    '📈', 'Báo cáo',           'pages/admin/reports.php'],
    ],
    'Hệ thống' => [
      ['settings',   '⚙️', 'Cài đặt',           'pages/admin/settings.php'],
    ],
  ],
  'doctor' => [
    'Tổng quan' => [
      ['dashboard',     '📊', 'Dashboard',       'pages/doctor/dashboard.php'],
    ],
    'Công việc' => [
      ['appointments',  '🗓️', 'Lịch hẹn',        'pages/doctor/appointments.php'],
      ['records',       '📋', 'Hồ sơ bệnh án',   'pages/doctor/records.php'],
      ['prescriptions', '💊', 'Đơn thuốc',       'pages/doctor/prescriptions.php'],
    ],
    'Cá nhân' => [
      ['profile',       '👤', 'Hồ sơ cá nhân',   'pages/doctor/profile.php'],
    ],
  ],
  'patient' => [
    'Tổng quan' => [
      ['dashboard',   '📊', 'Dashboard',         'pages/patient/dashboard.php'],
    ],
    'Dịch vụ' => [
      ['appointment', '🗓️', 'Đặt lịch khám',     'pages/patient/appointment.php'],
      ['history',     '📋', 'Lịch sử khám',      'pages/patient/history.php'],
      ['invoices',    '💰', 'Hóa đơn của tôi',   'pages/patient/invoices.php'],
    ],
    'Cá nhân' => [
      ['profile',     '👤', 'Hồ sơ cá nhân',     'pages/patient/profile.php'],
    ],
  ],
];

$roleLabel = ['admin'=>'Quản trị viên','doctor'=>'Bác sĩ','patient'=>'Bệnh nhân'];
$initials  = strtoupper(implode('', array_map(fn($w)=>$w[0], explode(' ', trim($name)))));
$initials  = mb_substr($initials, 0, 2, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle ?? 'MediCare Pro') ?> — MediCare Pro</title>
<link rel="stylesheet" href="<?= ROOT_URL ?>/assets/css/app.css">
</head>
<body>
<div class="app-layout">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sb-logo">
      <div class="sb-logo-ico">🏥</div>
      <span class="sb-logo-text">MediCare Pro</span>
    </div>

    <div class="sb-user">
      <div class="sb-user-wrap">
        <div class="sb-user-ava"><?= $initials ?></div>
        <div>
          <div class="sb-user-name"><?= e($name) ?></div>
          <div class="sb-user-role"><?= $roleLabel[$role] ?? $role ?></div>
        </div>
      </div>
    </div>

    <nav class="sb-nav">
      <?php foreach(($menus[$role] ?? []) as $section => $items): ?>
      <div class="sb-section"><?= $section ?></div>
      <?php foreach($items as [$key, $ico, $label, $href]): ?>
      <a href="<?= ROOT_URL ?>/<?= $href ?>" class="sb-link <?= ($activePage??'')===$key?'active':'' ?>">
        <span class="sb-ico"><?= $ico ?></span>
        <?= $label ?>
      </a>
      <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>

    <div class="sb-footer">
      <a href="<?= ROOT_URL ?>/logout.php" class="sb-logout">
        <span>🚪</span> Đăng xuất
      </a>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="app-main">
    <div class="app-topbar">
      <div class="topbar-title"><?= e($pageTitle ?? '') ?></div>
      <div class="topbar-right">
        <div class="topbar-notif">
          <button class="notif-btn">🔔</button>
          <div class="notif-dot"></div>
        </div>
        <a href="<?= ROOT_URL ?>/pages/<?= $role ?>/profile.php" class="topbar-user">
          <div class="topbar-ava"><?= $initials ?></div>
          <span class="topbar-uname"><?= e($name) ?></span>
        </a>
      </div>
    </div>
    <div class="app-content">
