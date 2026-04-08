<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('admin'); $pageTitle='Cài đặt hệ thống'; $activePage='settings';

// Đổi mật khẩu admin
$err=$ok='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=trim($_POST['action']??'');
    if($action==='change_password'){
        $oldPass=trim($_POST['old_password']??'');
        $newPass=trim($_POST['new_password']??'');
        $confirm=trim($_POST['confirm_password']??'');
        $me=db()->one("SELECT * FROM nguoidung WHERE id=? LIMIT 1",[$user['id']]);
        if(!$oldPass||!$newPass||!$confirm){$err='Vui lòng nhập đầy đủ thông tin.';}
        elseif($oldPass!==$me['mat_khau']){$err='Mật khẩu hiện tại không đúng.';}
        elseif($newPass!==$confirm){$err='Mật khẩu mới không khớp.';}
        elseif(strlen($newPass)<6){$err='Mật khẩu mới phải ít nhất 6 ký tự.';}
        else{
            db()->exec("UPDATE nguoidung SET mat_khau=? WHERE id=?",[$newPass,$user['id']]);
            $ok='Đổi mật khẩu thành công.';
        }
    }
    if($action==='update_profile'){
        $name=trim($_POST['ho_ten']??'');
        $phone=trim($_POST['dien_thoai']??'');
        if($name){
            db()->exec("UPDATE nguoidung SET ho_ten=?,dien_thoai=? WHERE id=?",[$name,$phone,$user['id']]);
            $_SESSION['u']['name']=$name;
            $_SESSION['u']['phone']=$phone;
            $ok='Cập nhật thông tin thành công.';
        }
    }
}
$me=db()->one("SELECT * FROM nguoidung WHERE id=? LIMIT 1",[$user['id']]);
$dbStats=[
    'Tổng người dùng'=>db()->val("SELECT COUNT(*) FROM nguoidung")??0,
    'Tổng lịch hẹn'=>db()->val("SELECT COUNT(*) FROM lichhen")??0,
    'Tổng hóa đơn'=>db()->val("SELECT COUNT(*) FROM hoadon")??0,
    'Tổng thuốc'=>db()->val("SELECT COUNT(*) FROM thuoc")??0,
    'Tổng chuyên khoa'=>db()->val("SELECT COUNT(*) FROM chuyenkhoa")??0,
];
require ROOT_PATH.'/includes/layout.php';
?>
<?php if($err)echo "<div class='flash-error'>⚠️ ".e($err)."</div>";if($ok)echo "<div class='flash-success'>✅ ".e($ok)."</div>";?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">

  <!-- Thông tin tài khoản -->
  <div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:24px">
    <div style="font-weight:700;font-size:.95rem;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--line)">👤 Thông tin tài khoản</div>
    <form method="POST">
      <input type="hidden" name="action" value="update_profile">
      <div class="app-fg"><label>Họ và tên</label><input type="text" name="ho_ten" value="<?=e($me['ho_ten']??'')?>"></div>
      <div class="app-fg"><label>Email</label><input type="email" value="<?=e($me['email']??'')?>" disabled style="background:#f8fafc"></div>
      <div class="app-fg"><label>Số điện thoại</label><input type="text" name="dien_thoai" value="<?=e($me['dien_thoai']??'')?>"></div>
      <div class="app-fg"><label>Vai trò</label><input value="Quản trị viên" disabled style="background:#f8fafc"></div>
      <button type="submit" class="btn-submit" style="margin-top:4px">Lưu thông tin</button>
    </form>
  </div>

  <!-- Đổi mật khẩu -->
  <div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:24px">
    <div style="font-weight:700;font-size:.95rem;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--line)">🔐 Đổi mật khẩu</div>
    <form method="POST">
      <input type="hidden" name="action" value="change_password">
      <div class="app-fg"><label>Mật khẩu hiện tại</label><input type="password" name="old_password" required></div>
      <div class="app-fg"><label>Mật khẩu mới</label><input type="password" name="new_password" required minlength="6"></div>
      <div class="app-fg"><label>Xác nhận mật khẩu mới</label><input type="password" name="confirm_password" required></div>
      <button type="submit" class="btn-submit" style="margin-top:4px">Đổi mật khẩu</button>
    </form>
  </div>

</div>

<!-- Thống kê DB -->
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:24px;margin-top:24px">
  <div style="font-weight:700;font-size:.95rem;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--line)">🗄️ Thống kê cơ sở dữ liệu</div>
  <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:12px">
    <?php foreach($dbStats as $label=>$val):?>
    <div style="background:var(--frost);border-radius:12px;padding:16px;text-align:center">
      <div style="font-size:1.5rem;font-weight:800;color:var(--p-dk)"><?=$val?></div>
      <div style="font-size:.75rem;color:var(--muted);margin-top:4px"><?=$label?></div>
    </div>
    <?php endforeach;?>
  </div>
</div>

<!-- About -->
<div style="background:linear-gradient(135deg,var(--p),var(--emerald));border-radius:16px;padding:24px;margin-top:24px;color:#fff">
  <div style="font-size:1.1rem;font-weight:700;margin-bottom:8px">🏥 MediCare Pro</div>
  <div style="opacity:.85;font-size:.88rem;line-height:1.6">Hệ thống quản lý phòng khám hiện đại · PHP 8.3 + MySQL<br>Phiên bản 3.0 · Thu Duc College of Technology © 2026</div>
</div>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
