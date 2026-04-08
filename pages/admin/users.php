<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('admin'); $pageTitle='Quản lý người dùng'; $activePage='users';
$err=$ok='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=trim($_POST['action']??'');
    $ho_ten=trim($_POST['ho_ten']??'');
    $email=trim($_POST['email']??'');
    $pass=trim($_POST['mat_khau']??'');
    $role=trim($_POST['vai_tro']??'patient');
    $status=trim($_POST['trang_thai']??'active');
    $uid=intval($_POST['uid']??0);

    if($action==='add'){
        if(!$ho_ten||!$email||!$pass){$err='Vui lòng nhập đầy đủ thông tin.';}
        elseif(db()->one("SELECT id FROM nguoidung WHERE email=? LIMIT 1",[$email])){$err='Email đã tồn tại.';}
        else{db()->insert("INSERT INTO nguoidung (ho_ten,email,mat_khau,vai_tro,trang_thai) VALUES (?,?,?,?,?)",[$ho_ten,$email,$pass,$role,$status]);$ok='Thêm người dùng thành công.';}
    }
    elseif($action==='edit'&&$uid){
        db()->exec("UPDATE nguoidung SET ho_ten=?,vai_tro=?,trang_thai=? WHERE id=?",[$ho_ten,$role,$status,$uid]);
        if($pass) db()->exec("UPDATE nguoidung SET mat_khau=? WHERE id=?",[$pass,$uid]);
        $ok='Cập nhật người dùng thành công.';
    }
    elseif($action==='delete'&&$uid){
        db()->exec("UPDATE nguoidung SET trang_thai='inactive' WHERE id=?",[$uid]);
        $ok='Đã vô hiệu hóa tài khoản.';
    }
}

$filter=$_GET['role']??'all';
$sql="SELECT * FROM nguoidung WHERE 1";
$params=[];
if($filter!=='all'){$sql.=" AND vai_tro=?";$params[]=$filter;}
$sql.=" ORDER BY ngay_tao DESC";
$users=db()->all($sql,$params)??[];
require ROOT_PATH.'/includes/layout.php';
?>
<?php if($err) echo "<div class='flash-error'>⚠️ {$err}</div>"; if($ok) echo "<div class='flash-success'>✅ {$ok}</div>"; ?>
<div style="display:flex;gap:8px;margin-bottom:20px;align-items:center">
<?php foreach(['all'=>'Tất cả','admin'=>'Admin','doctor'=>'Bác sĩ','patient'=>'Bệnh nhân'] as $v=>$l):$a=$filter===$v;?>
<a href="?role=<?=$v?>" style="padding:7px 14px;border-radius:9px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?=$a?'var(--p)':'#fff'?>;color:<?=$a?'#fff':'var(--muted)'?>;border:1.5px solid <?=$a?'var(--p)':'var(--line)'?>"><?=$l?></a>
<?php endforeach;?>
<button onclick="document.getElementById('addModal').style.display='flex'" style="margin-left:auto;padding:9px 18px;border-radius:9px;font-size:.83rem;font-weight:700;background:linear-gradient(135deg,var(--p),var(--p-dk));color:#fff;border:none;cursor:pointer">+ Thêm người dùng</button>
</div>
<div class="data-table-wrap">
<div class="data-table-head"><h3>Danh sách người dùng (<?=count($users)?>)</h3><div class="table-search"><input type="text" placeholder="Tìm kiếm..."></div></div>
<table><thead><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Trạng thái</th><th>Ngày tạo</th><th>Thao tác</th></tr></thead>
<tbody>
<?php foreach($users as $u):
  $rb=['admin'=>'badge-violet','doctor'=>'badge-blue','patient'=>'badge-green'];
  $bc=$rb[$u['vai_tro']]??'badge-gray';
  $sb=$u['trang_thai']==='active'?'badge-green':'badge-rose';
  $sl=$u['trang_thai']==='active'?'Hoạt động':'Đã khóa';
?>
<tr>
<td style="font-weight:700;color:var(--muted)">#<?=$u['id']?></td>
<td style="font-weight:600"><?=e($u['ho_ten'])?></td>
<td style="color:var(--muted)"><?=e($u['email'])?></td>
<td><span class="badge <?=$bc?>"><?=ucfirst($u['vai_tro'])?></span></td>
<td><span class="badge <?=$sb?>"><?=$sl?></span></td>
<td style="color:var(--muted);font-size:.8rem"><?=date('d/m/Y',strtotime($u['ngay_tao']??'now'))?></td>
<td style="display:flex;gap:6px">
<form method="POST" style="display:inline">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="uid" value="<?=$u['id']?>">
<button type="submit" data-confirm="Vô hiệu hóa tài khoản này?" class="btn-sm btn-sm-danger">Khóa</button>
</form>
</td></tr>
<?php endforeach;?>
</tbody></table></div>

<!-- Add modal -->
<div id="addModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;align-items:center;justify-content:center">
<div style="background:#fff;border-radius:20px;padding:28px;width:100%;max-width:480px;box-shadow:0 20px 60px rgba(0,0,0,.25)">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
<h3 style="font-size:1rem;font-weight:700">Thêm người dùng mới</h3>
<button onclick="document.getElementById('addModal').style.display='none'" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--muted)">×</button>
</div>
<form method="POST">
<input type="hidden" name="action" value="add">
<div class="form-grid-2">
<div class="app-fg"><label>Họ và tên *</label><input type="text" name="ho_ten" required></div>
<div class="app-fg"><label>Email *</label><input type="email" name="email" required></div>
<div class="app-fg"><label>Mật khẩu *</label><input type="password" name="mat_khau" required></div>
<div class="app-fg"><label>Vai trò</label><select name="vai_tro"><option value="patient">Bệnh nhân</option><option value="doctor">Bác sĩ</option><option value="admin">Admin</option></select></div>
</div>
<div style="display:flex;gap:10px;margin-top:16px">
<button type="submit" class="btn-submit" style="flex:1">Thêm người dùng</button>
<button type="button" onclick="document.getElementById('addModal').style.display='none'" style="flex:1;padding:13px;border:1.5px solid var(--line);border-radius:11px;background:#fff;font-size:.95rem;font-weight:600;cursor:pointer">Hủy</button>
</div>
</form>
</div></div>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>