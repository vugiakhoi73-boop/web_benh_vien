<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('patient'); $pageTitle='Hồ sơ cá nhân'; $activePage='profile';
$err=$ok='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=trim($_POST['action']??'');
    if($action==='update'){
        $name=trim($_POST['ho_ten']??'');
        $phone=trim($_POST['dien_thoai']??'');
        $ngaysinh=trim($_POST['ngay_sinh']??'')?:null;
        $gioitinh=trim($_POST['gioi_tinh']??'')?:null;
        $diachi=trim($_POST['dia_chi']??'');
        if($name){
            db()->exec("UPDATE nguoidung SET ho_ten=?,dien_thoai=?,ngay_sinh=?,gioi_tinh=?,dia_chi=? WHERE id=?",
                [$name,$phone,$ngaysinh,$gioitinh,$diachi,$user['id']]);
            $_SESSION['u']['name']=$name; $_SESSION['u']['phone']=$phone;
            $ok='Cập nhật hồ sơ thành công.';
        } else $err='Vui lòng nhập họ tên.';
    }
    if($action==='change_password'){
        $old=trim($_POST['old_password']??'');
        $new=trim($_POST['new_password']??'');
        $con=trim($_POST['confirm_password']??'');
        $me=db()->one("SELECT mat_khau FROM nguoidung WHERE id=? LIMIT 1",[$user['id']]);
        if(!$old||!$new||!$con) $err='Vui lòng nhập đầy đủ.';
        elseif($old!==$me['mat_khau']) $err='Mật khẩu hiện tại không đúng.';
        elseif($new!==$con) $err='Mật khẩu mới không khớp.';
        elseif(strlen($new)<6) $err='Mật khẩu mới phải ít nhất 6 ký tự.';
        else{ db()->exec("UPDATE nguoidung SET mat_khau=? WHERE id=?",[$new,$user['id']]); $ok='Đổi mật khẩu thành công.'; }
    }
}
$me=db()->one("SELECT * FROM nguoidung WHERE id=? LIMIT 1",[$user['id']]);
$totalAppts=db()->val("SELECT COUNT(*) FROM lichhen WHERE patient_id=?",[$user['id']])??0;
$doneAppts=db()->val("SELECT COUNT(*) FROM lichhen WHERE patient_id=? AND trang_thai='completed'",[$user['id']])??0;
require ROOT_PATH.'/includes/layout.php';
?>
<?php if($err)echo "<div class='flash-error'>⚠️ ".e($err)."</div>";if($ok)echo "<div class='flash-success'>✅ ".e($ok)."</div>";?>
<div style="display:grid;grid-template-columns:260px 1fr;gap:24px">
  <div>
    <div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:24px;text-align:center;margin-bottom:16px">
      <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#0ea5e9,#10b981);display:flex;align-items:center;justify-content:center;font-size:1.6rem;font-weight:800;color:#fff;margin:0 auto 12px">
        <?=mb_strtoupper(mb_substr($me['ho_ten'],0,1,'UTF-8'),'UTF-8')?>
      </div>
      <div style="font-weight:700"><?=e($me['ho_ten'])?></div>
      <div style="font-size:.8rem;color:var(--muted);margin-top:3px">Bệnh nhân · <?=e($me['email'])?></div>
    </div>
    <div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:16px">
      <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--line)">
        <span style="font-size:.82rem;color:var(--muted)">Tổng lịch khám</span>
        <span style="font-weight:700;color:var(--p-dk)"><?=$totalAppts?></span>
      </div>
      <div style="display:flex;justify-content:space-between;padding:10px 0">
        <span style="font-size:.82rem;color:var(--muted)">Đã hoàn thành</span>
        <span style="font-weight:700;color:#059669"><?=$doneAppts?></span>
      </div>
    </div>
  </div>
  <div style="display:flex;flex-direction:column;gap:20px">
    <div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:24px">
      <div style="font-weight:700;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--line)">👤 Thông tin cá nhân</div>
      <form method="POST">
        <input type="hidden" name="action" value="update">
        <div class="form-grid-2">
          <div class="app-fg"><label>Họ và tên *</label><input type="text" name="ho_ten" value="<?=e($me['ho_ten'])?>" required></div>
          <div class="app-fg"><label>Email</label><input type="email" value="<?=e($me['email'])?>" disabled style="background:#f8fafc"></div>
          <div class="app-fg"><label>Số điện thoại</label><input type="text" name="dien_thoai" value="<?=e($me['dien_thoai']??'')?>"></div>
          <div class="app-fg"><label>Ngày sinh</label><input type="date" name="ngay_sinh" value="<?=e($me['ngay_sinh']??'')?>"></div>
          <div class="app-fg"><label>Giới tính</label>
            <select name="gioi_tinh">
              <option value="">-- Chọn --</option>
              <option value="Nam" <?=($me['gioi_tinh']??'')==='Nam'?'selected':''?>>Nam</option>
              <option value="Nữ" <?=($me['gioi_tinh']??'')==='Nữ'?'selected':''?>>Nữ</option>
              <option value="Khác" <?=($me['gioi_tinh']??'')==='Khác'?'selected':''?>>Khác</option>
            </select>
          </div>
          <div class="app-fg" style="grid-column:1/-1"><label>Địa chỉ</label><input type="text" name="dia_chi" value="<?=e($me['dia_chi']??'')?>" placeholder="Số nhà, đường, phường, quận..."></div>
        </div>
        <button type="submit" class="btn-submit" style="margin-top:4px">Lưu thông tin</button>
      </form>
    </div>
    <div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:24px">
      <div style="font-weight:700;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--line)">🔐 Đổi mật khẩu</div>
      <form method="POST">
        <input type="hidden" name="action" value="change_password">
        <div class="form-grid-2">
          <div class="app-fg" style="grid-column:1/-1"><label>Mật khẩu hiện tại</label><input type="password" name="old_password" required></div>
          <div class="app-fg"><label>Mật khẩu mới</label><input type="password" name="new_password" required></div>
          <div class="app-fg"><label>Xác nhận</label><input type="password" name="confirm_password" required></div>
        </div>
        <button type="submit" class="btn-submit" style="margin-top:4px">Đổi mật khẩu</button>
      </form>
    </div>
  </div>
</div>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
