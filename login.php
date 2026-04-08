<?php
define('ROOT_PATH', __DIR__);
define('ROOT_URL',  '');
require_once ROOT_PATH.'/config/bootstrap.php';

if (logged()) redirect('/pages/'.myRole().'/dashboard.php');

$tab = $_GET['tab'] ?? 'login';
$err = $ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($tab === 'login') {
        $email = trim($_POST['email'] ?? '');
        $pass  = trim($_POST['password'] ?? '');
        $role  = trim($_POST['role'] ?? 'patient');

        if (!$email || !$pass) {
            $err = 'Vui lòng nhập đầy đủ email và mật khẩu.';
        } else {
            $u = db()->one(
                "SELECT * FROM nguoidung WHERE email=? AND trang_thai='active' LIMIT 1",
                [$email]
            );
            if ($u && $pass === $u['mat_khau'] && $u['vai_tro'] === $role) {
                $_SESSION['u'] = [
                    'id'    => $u['id'],
                    'name'  => $u['ho_ten'],
                    'email' => $u['email'],
                    'role'  => $u['vai_tro'],
                    'spec'  => $u['chuyen_khoa'] ?? '',
                    'phone' => $u['dien_thoai']  ?? '',
                ];
                $_SESSION['login_time'] = time();
                redirect('/pages/'.$u['vai_tro'].'/dashboard.php');
            } else {
                $err = 'Email, mật khẩu hoặc vai trò không đúng.';
            }
        }
    }

    if ($tab === 'register') {
        $name  = trim($_POST['ho_ten']   ?? '');
        $email = trim($_POST['email']    ?? '');
        $pass  = trim($_POST['password'] ?? '');

        if (!$name || !$email || !$pass) {
            $err = 'Vui lòng nhập đầy đủ thông tin.';
        } elseif (strlen($pass) < 6) {
            $err = 'Mật khẩu phải có ít nhất 6 ký tự.';
        } elseif (db()->one("SELECT id FROM nguoidung WHERE email=? LIMIT 1", [$email])) {
            $err = 'Email này đã được sử dụng.';
        } else {
            db()->insert(
                "INSERT INTO nguoidung (ho_ten,email,mat_khau,vai_tro,trang_thai) VALUES (?,?,?,'patient','active')",
                [$name, $email, $pass]
            );
            $ok = '✅ Đăng ký thành công! Bạn có thể đăng nhập ngay.';
            $tab = 'login';
        }
    }
}

$preRole = $_GET['role'] ?? ($_POST['role'] ?? 'patient');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $tab==='register' ? 'Đăng ký' : 'Đăng nhập' ?> — MediCare Pro</title>
<link rel="stylesheet" href="<?= ROOT_URL ?>/assets/css/app.css">
</head>
<body>
<div class="auth-page">

  <!-- LEFT PANEL -->
  <div class="auth-left">
    <a href="home.php" class="auth-logo">
      <div class="auth-logo-ico">🏥</div>
      <span class="auth-logo-text">MediCare Pro</span>
    </a>
    <div class="auth-headline">
      <h2>Chào mừng<br>trở lại <em>👋</em></h2>
      <p>Đăng nhập để tiếp tục sử dụng hệ thống quản lý y tế thông minh của chúng tôi.</p>
      <div class="auth-features">
        <div class="auth-feat">
          <div class="auth-feat-ico" style="background:rgba(14,165,233,.18)">🗓️</div>
          <div>
            <div class="auth-feat-title">Đặt lịch khám trực tuyến</div>
            <div class="auth-feat-sub">Chọn bác sĩ và giờ khám nhanh chóng</div>
          </div>
        </div>
        <div class="auth-feat">
          <div class="auth-feat-ico" style="background:rgba(16,185,129,.18)">📋</div>
          <div>
            <div class="auth-feat-title">Hồ sơ bệnh án điện tử</div>
            <div class="auth-feat-sub">Lưu trữ và truy cập mọi lúc mọi nơi</div>
          </div>
        </div>
        <div class="auth-feat">
          <div class="auth-feat-ico" style="background:rgba(139,92,246,.18)">💊</div>
          <div>
            <div class="auth-feat-title">Kê đơn thuốc điện tử</div>
            <div class="auth-feat-sub">Tra cứu và tạo đơn nhanh, không giấy tờ</div>
          </div>
        </div>
      </div>
    </div>
    <div class="auth-foot">© 2026 MediCare Pro · Thu Duc College of Technology</div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="auth-right">
    <div class="auth-box">
      <a href="home.php" class="auth-back">← Quay về trang chủ</a>

      <div class="auth-tabs">
        <a href="login.php" class="auth-tab <?= $tab==='login'?'active':'' ?>">Đăng nhập</a>
        <a href="login.php?tab=register" class="auth-tab <?= $tab==='register'?'active':'' ?>">Đăng ký</a>
      </div>

      <?php if($err): ?>
      <div class="err-alert">⚠️ <?= e($err) ?></div>
      <?php endif; ?>
      <?php if($ok): ?>
      <div class="ok-alert"><?= e($ok) ?></div>
      <?php endif; ?>

      <?php if($tab === 'login'): ?>

        <div class="auth-form-title">Chào mừng trở lại</div>
        <p class="auth-form-sub">Chọn vai trò và nhập thông tin đăng nhập</p>

        <form method="POST" action="login.php">
          <input type="hidden" name="tab" value="login">

          <div style="margin-bottom:20px">
            <div style="font-size:.8rem;font-weight:600;color:#374151;margin-bottom:10px">Vai trò đăng nhập</div>
            <div class="role-picker">
              <?php foreach([['admin','⚙️','Admin'],['doctor','👨‍⚕️','Bác sĩ'],['patient','🧑','Bệnh nhân']] as [$v,$i,$l]): ?>
              <label class="role-pick">
                <input type="radio" name="role" value="<?= $v ?>" <?= $preRole===$v?'checked':'' ?>>
                <div class="role-pick-btn">
                  <span class="rp-ico"><?= $i ?></span>
                  <span class="rp-lbl"><?= $l ?></span>
                </div>
              </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="fg">
            <label>Email</label>
            <input type="email" name="email" placeholder="email@yte.vn" value="<?= old('email') ?>" required autofocus>
          </div>
          <div class="fg">
            <label>Mật khẩu</label>
            <input type="password" name="password" placeholder="••••••••" required>
          </div>

          <button type="submit" class="btn-submit">🔐 Đăng nhập</button>

          <div class="hint-accounts">
            <strong>Tài khoản test:</strong><br>
            ⚙️ Admin: <strong>admin@yte.vn</strong> / admin123<br>
            👨‍⚕️ Bác sĩ: <strong>doctor@yte.vn</strong> / doctor123<br>
            🧑 Bệnh nhân: <strong>patient@yte.vn</strong> / patient123
          </div>
        </form>

      <?php else: ?>

        <div class="auth-form-title">Tạo tài khoản mới</div>
        <p class="auth-form-sub">Đăng ký miễn phí với vai trò Bệnh nhân</p>

        <form method="POST" action="login.php?tab=register">
          <input type="hidden" name="tab" value="register">
          <div class="fg">
            <label>Họ và tên</label>
            <input type="text" name="ho_ten" placeholder="Nguyễn Văn A" value="<?= old('ho_ten') ?>" required>
          </div>
          <div class="fg">
            <label>Email</label>
            <input type="email" name="email" placeholder="email@gmail.com" value="<?= old('email') ?>" required>
          </div>
          <div class="fg">
            <label>Mật khẩu</label>
            <input type="password" name="password" placeholder="Tối thiểu 6 ký tự" required>
            <div class="fg-hint">Mật khẩu phải có ít nhất 6 ký tự</div>
          </div>
          <button type="submit" class="btn-submit">🚀 Tạo tài khoản</button>
        </form>

        <div class="auth-switch">Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a></div>

      <?php endif; ?>
    </div>
  </div>

</div>
<script src="<?= ROOT_URL ?>/assets/js/app.js"></script>
</body>
</html>
