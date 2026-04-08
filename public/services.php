<?php
define('ROOT_PATH', dirname(__DIR__));
define('ROOT_URL',  '');
require_once ROOT_PATH.'/config/bootstrap.php';
?><!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title><?= ucfirst('services') ?> — MediCare Pro</title><link rel="stylesheet" href="<?= ROOT_URL ?>/assets/css/app.css"></head><body>
<nav class="pub-nav"><div class="pub-nav-inner"><a href="<?= ROOT_URL ?>/home.php" class="nav-logo"><div class="nav-logo-ico">🏥</div><span class="nav-logo-text">MediCare Pro</span></a><div class="nav-actions"><a href="<?= ROOT_URL ?>/login.php" class="btn-ghost">Đăng nhập</a><a href="<?= ROOT_URL ?>/login.php?tab=register" class="btn-primary">Đăng ký</a></div></div></nav>
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding-top:80px">
  <div style="text-align:center"><div style="font-size:3rem;margin-bottom:16px">🚧</div><h2>Đang phát triển</h2><p style="color:#64748b;margin:12px 0 24px">Trang <?= ucfirst('services') ?> sẽ sớm ra mắt.</p><a href="<?= ROOT_URL ?>/home.php" class="btn-primary">← Về trang chủ</a></div>
</div></body></html>
