<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('doctor'); $pageTitle='Hồ sơ cá nhân'; $activePage='profile';
$err=$ok='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=trim($_POST['action']??'');
    if($action==='update'){
        $name=trim($_POST['ho_ten']??'');
        $phone=trim($_POST['dien_thoai']??'');
        $spec=trim($_POST['chuyen_khoa']??'');
        if($name){
            db()->exec("UPDATE nguoidung SET ho_ten=?,dien_thoai=?,chuyen_khoa=? WHERE id=?",[$name,$phone,$spec,$user['id']]);
            $_SESSION['u']['name']=$name; $_SESSION['u']['spec']=$spec; $_SESSION['u']['phone']=$phone;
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
$totalAppts=db()->val("SELECT COUNT(*) FROM lichhen WHERE doctor_id=?",[$user['id']])??0;
$doneAppts=db()->val("SELECT COUNT(*) FROM lichhen WHERE doctor_id=? AND trang_thai='completed'",[$user['id']])??0;
$totalPats=db()->val("SELECT COUNT(DISTINCT patient_id) FROM lichhen WHERE doctor_id=?",[$user['id']])??0;
$cks=db()->all("SELECT ten FROM chuyenkhoa ORDER BY ten")??[];
require ROOT_PATH.'/includes/layout.php';
?>
<?php if($err)echo "<div class='flash-error'>⚠️ ".e($err)."</div>";if($ok)echo "<div class='flash-success'>✅ ".e($ok)."</div>";?>
<div style="display:grid;grid-template-columns:280px 1fr;gap:24px">

  <!-- Left card -->
  <div>
    <div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:24px;text-align:center;margin-bottom:16px">
      <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--p),var(--emerald));display:flex;align-items:center;justify-content:center;font-size:1.8rem;font-weight:800;color:#fff;margin:0 auto 14px">
        <?=mb_strtoupper(mb_substr($me['ho_ten'],0,1,'UTF-8'),'UTF-8')?>
      </div>
      <div style="font-weight:700;font-size:1rem">BS. <?=e($me['ho_ten'])?></div>
      <div style="font-size:.82rem;color:var(--muted);margin-top:4px"><?=e($me['chuyen_khoa']??'Chưa cập nhật')?></div>
      <div style="font-size:.78rem;color:var(--muted);margin-top:2px"><?=e($me['email'])?></div>
    </div>
    <div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:16px">
      <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--line)">
        <span style="font-size:.82rem;color:var(--muted)">Tổng lịch hẹn</span>
        <span style="font-weight:700;color:var(--p-dk)"><?=$totalAppts?></span>
      </div>
      <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--line)">
        <span style="font-size:.82rem;color:var(--muted)">Đã hoàn thành</span>
        <span style="font-weight:700;color:#059669"><?=$doneAppts?></span>
      </div>
      <div style="display:flex;justify-content:space-between;padding:10px 0">
        <span style="font-size:.82rem;color:var(--muted)">Bệnh nhân</span>
        <span style="font-weight:700"><?=$totalPats?></span>
      </div>
    </div>
  </div>

  <!-- Right forms -->
  <div style="display:flex;flex-direction:column;gap:20px">
    <div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:24px">
      <div style="font-weight:700;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--line)">👤 Thông tin cá nhân</div>
      <form method="POST">
        <input type="hidden" name="action" value="update">
        <div class="form-grid-2">
          <div class="app-fg"><label>Họ và tên *</label><input type="text" name="ho_ten" value="<?=e($me['ho_ten'])?>" required></div>
          <div class="app-fg"><label>Email</label><input type="email" value="<?=e($me['email'])?>" disabled style="background:#f8fafc"></div>
          <div class="app-fg"><label>Số điện thoại</label><input type="text" name="dien_thoai" value="<?=e($me['dien_thoai']??'')?>"></div>
          <div class="app-fg"><label>Chuyên khoa</label>
            <select name="chuyen_khoa">
              <option value="">-- Chọn chuyên khoa --</option>
              <?php foreach($cks as $ck):?><option value="<?=e($ck['ten'])?>" <?=($me['chuyen_khoa']??'')===$ck['ten']?'selected':''?>><?=e($ck['ten'])?></option><?php endforeach;?>
            </select>
          </div>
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
