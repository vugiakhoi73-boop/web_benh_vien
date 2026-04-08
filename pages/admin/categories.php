<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('admin'); $pageTitle='Danh mục chuyên khoa'; $activePage='categories';
$err='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=trim($_POST['action']??'');
    $ten=trim($_POST['ten']??'');
    $mota=trim($_POST['mo_ta']??'');
    $phong=trim($_POST['phong']??'');
    $cid=intval($_POST['cid']??0);

    if($action==='add'){
        if(!$ten){$err='Vui lòng nhập tên chuyên khoa.';}
        else{
            db()->insert("INSERT INTO chuyenkhoa (ten,mo_ta,phong) VALUES (?,?,?)",[$ten,$mota,$phong]);
            flash('success','Thêm chuyên khoa thành công.'); redirect('/pages/admin/categories.php');
        }
    } elseif($action==='edit'&&$cid){
        db()->exec("UPDATE chuyenkhoa SET ten=?,mo_ta=?,phong=? WHERE id=?",[$ten,$mota,$phong,$cid]);
        flash('success','Cập nhật thành công.'); redirect('/pages/admin/categories.php');
    } elseif($action==='delete'&&$cid){
        db()->exec("DELETE FROM chuyenkhoa WHERE id=?",[$cid]);
        flash('success','Đã xóa chuyên khoa.'); redirect('/pages/admin/categories.php');
    }
}

$cats=db()->all("SELECT c.*, COUNT(DISTINCT n.id) AS so_bacsi FROM chuyenkhoa c LEFT JOIN nguoidung n ON n.chuyen_khoa=c.ten AND n.vai_tro='doctor' AND n.trang_thai='active' GROUP BY c.id ORDER BY c.ten ASC")??[];
$editCat=null;
if(isset($_GET['edit'])){$editCat=db()->one("SELECT * FROM chuyenkhoa WHERE id=? LIMIT 1",[intval($_GET['edit'])]);}
require ROOT_PATH.'/includes/layout.php';
?>
<?php $f=getFlash('success');if($f)echo "<div class='flash-success'>✅ {$f}</div>";if($err)echo "<div class='flash-error'>⚠️ ".e($err)."</div>";?>

<div style="display:flex;justify-content:flex-end;margin-bottom:20px">
  <button onclick="document.getElementById('addModal').style.display='flex'" style="padding:9px 18px;border-radius:9px;font-size:.83rem;font-weight:700;background:linear-gradient(135deg,var(--p),var(--p-dk));color:#fff;border:none;cursor:pointer">+ Thêm chuyên khoa</button>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px">
<?php $icons=['Tim mạch'=>'❤️','Nhi khoa'=>'👶','Da liễu'=>'🔬','Nội khoa'=>'🩺','Mắt'=>'👁️','Tai Mũi Họng'=>'👂','Xương khớp'=>'🦴','Thần kinh'=>'🧠'];
foreach($cats as $c):
  $ico=$icons[$c['ten']]??'🏥';
?>
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:20px">
  <div style="display:flex;align-items:center;gap:14px;margin-bottom:14px">
    <div style="width:48px;height:48px;border-radius:13px;background:var(--p-lt);display:flex;align-items:center;justify-content:center;font-size:1.4rem;flex-shrink:0"><?=$ico?></div>
    <div>
      <div style="font-weight:700;font-size:.95rem"><?=e($c['ten'])?></div>
      <div style="font-size:.75rem;color:var(--muted)"><?=e($c['phong']??'Chưa có phòng')?></div>
    </div>
  </div>
  <?php if($c['mo_ta']):?><p style="font-size:.82rem;color:var(--muted);margin-bottom:14px"><?=e($c['mo_ta'])?></p><?php endif;?>
  <div style="display:flex;align-items:center;justify-content:space-between">
    <span style="font-size:.78rem;color:var(--muted)">👨‍⚕️ <?=$c['so_bacsi']?> bác sĩ</span>
    <div style="display:flex;gap:6px">
      <a href="?edit=<?=$c['id']?>" class="btn-sm btn-sm-primary">Sửa</a>
      <form method="POST" style="display:inline">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="cid" value="<?=$c['id']?>">
        <button type="submit" data-confirm="Xóa chuyên khoa <?=e($c['ten'])?>?" class="btn-sm btn-sm-danger">Xóa</button>
      </form>
    </div>
  </div>
</div>
<?php endforeach;?>
</div>

<!-- Add Modal -->
<div id="addModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;align-items:center;justify-content:center">
<div style="background:#fff;border-radius:20px;padding:28px;width:100%;max-width:460px;box-shadow:0 20px 60px rgba(0,0,0,.25)">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h3 style="font-size:1rem;font-weight:700">Thêm chuyên khoa</h3>
    <button onclick="document.getElementById('addModal').style.display='none'" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--muted)">×</button>
  </div>
  <form method="POST">
    <input type="hidden" name="action" value="add">
    <div class="app-fg"><label>Tên chuyên khoa *</label><input type="text" name="ten" placeholder="VD: Tim mạch" required></div>
    <div class="app-fg"><label>Mô tả</label><textarea name="mo_ta" rows="2" placeholder="Mô tả ngắn về chuyên khoa..."></textarea></div>
    <div class="app-fg"><label>Phòng khám</label><input type="text" name="phong" placeholder="VD: Phòng 101"></div>
    <div style="display:flex;gap:10px;margin-top:16px">
      <button type="submit" class="btn-submit" style="flex:1">Thêm</button>
      <button type="button" onclick="document.getElementById('addModal').style.display='none'" style="flex:1;padding:13px;border:1.5px solid var(--line);border-radius:11px;background:#fff;font-size:.95rem;font-weight:600;cursor:pointer">Hủy</button>
    </div>
  </form>
</div></div>

<?php if($editCat):?>
<div style="display:flex;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;align-items:center;justify-content:center">
<div style="background:#fff;border-radius:20px;padding:28px;width:100%;max-width:460px;box-shadow:0 20px 60px rgba(0,0,0,.25)">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h3 style="font-size:1rem;font-weight:700">Sửa chuyên khoa</h3>
    <a href="?" style="font-size:1.3rem;color:var(--muted);text-decoration:none">×</a>
  </div>
  <form method="POST">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="cid" value="<?=$editCat['id']?>">
    <div class="app-fg"><label>Tên chuyên khoa *</label><input type="text" name="ten" value="<?=e($editCat['ten'])?>" required></div>
    <div class="app-fg"><label>Mô tả</label><textarea name="mo_ta" rows="2"><?=e($editCat['mo_ta']??'')?></textarea></div>
    <div class="app-fg"><label>Phòng khám</label><input type="text" name="phong" value="<?=e($editCat['phong']??'')?>"></div>
    <div style="display:flex;gap:10px;margin-top:16px">
      <button type="submit" class="btn-submit" style="flex:1">Lưu</button>
      <a href="?" style="flex:1;padding:13px;border:1.5px solid var(--line);border-radius:11px;background:#fff;font-size:.95rem;font-weight:600;cursor:pointer;text-align:center;text-decoration:none;color:var(--ink)">Hủy</a>
    </div>
  </form>
</div></div>
<?php endif;?>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
