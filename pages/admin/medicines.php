<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('admin'); $pageTitle='Kho thuốc'; $activePage='medicines';
$err='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=trim($_POST['action']??'');
    $ma=trim($_POST['ma_thuoc']??'');
    $ten=trim($_POST['ten_thuoc']??'');
    $loai=trim($_POST['loai']??'');
    $donvi=trim($_POST['don_vi']??'');
    $gianhap=floatval($_POST['gia_nhap']??0);
    $giaban=floatval($_POST['gia_ban']??0);
    $tonkho=intval($_POST['ton_kho']??0);
    $hansudung=trim($_POST['han_su_dung']??'');
    $trangthai=trim($_POST['trang_thai']??'ok');
    $mid=intval($_POST['mid']??0);

    if($action==='add'){
        if(!$ma||!$ten){$err='Vui lòng nhập đầy đủ mã và tên thuốc.';}
        elseif(db()->one("SELECT id FROM thuoc WHERE ma_thuoc=? LIMIT 1",[$ma])){$err='Mã thuốc đã tồn tại.';}
        else{
            db()->insert("INSERT INTO thuoc (ma_thuoc,ten_thuoc,loai,don_vi,gia_nhap,gia_ban,ton_kho,han_su_dung,trang_thai) VALUES (?,?,?,?,?,?,?,?,?)",
                [$ma,$ten,$loai,$donvi,$gianhap,$giaban,$tonkho,$hansudung?:null,$trangthai]);
            flash('success','Thêm thuốc thành công.'); redirect('/pages/admin/medicines.php');
        }
    } elseif($action==='edit'&&$mid){
        db()->exec("UPDATE thuoc SET ten_thuoc=?,loai=?,don_vi=?,gia_nhap=?,gia_ban=?,ton_kho=?,han_su_dung=?,trang_thai=? WHERE id=?",
            [$ten,$loai,$donvi,$gianhap,$giaban,$tonkho,$hansudung?:null,$trangthai,$mid]);
        flash('success','Cập nhật thuốc thành công.'); redirect('/pages/admin/medicines.php');
    } elseif($action==='delete'&&$mid){
        db()->exec("DELETE FROM thuoc WHERE id=?",[$mid]);
        flash('success','Đã xóa thuốc.'); redirect('/pages/admin/medicines.php');
    }
}

$search=trim($_GET['q']??'');
$sql="SELECT * FROM thuoc WHERE 1";
$params=[];
if($search){$sql.=" AND (ten_thuoc LIKE ? OR ma_thuoc LIKE ?)";$params[]="%$search%";$params[]="%$search%";}
$sql.=" ORDER BY ten_thuoc ASC";
$meds=db()->all($sql,$params)??[];
$editMed=null;
if(isset($_GET['edit'])){$editMed=db()->one("SELECT * FROM thuoc WHERE id=? LIMIT 1",[intval($_GET['edit'])]);}
require ROOT_PATH.'/includes/layout.php';
?>
<?php $f=getFlash('success');if($f)echo "<div class='flash-success'>✅ {$f}</div>";if($err)echo "<div class='flash-error'>⚠️ ".e($err)."</div>";?>

<div style="display:flex;gap:10px;align-items:center;margin-bottom:20px">
  <form method="GET" style="flex:1">
    <div class="table-search" style="max-width:320px">
      <input type="text" name="q" placeholder="Tìm theo tên, mã thuốc..." value="<?=e($search)?>">
    </div>
  </form>
  <button onclick="document.getElementById('addModal').style.display='flex'" style="padding:9px 18px;border-radius:9px;font-size:.83rem;font-weight:700;background:linear-gradient(135deg,var(--p),var(--p-dk));color:#fff;border:none;cursor:pointer">+ Thêm thuốc</button>
</div>

<div class="data-table-wrap">
  <div class="data-table-head"><h3>Danh sách thuốc (<?=count($meds)?>)</h3></div>
  <table>
    <thead><tr><th>Mã</th><th>Tên thuốc</th><th>Loại</th><th>Đơn vị</th><th>Giá bán</th><th>Tồn kho</th><th>Hạn SD</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
    <tbody>
    <?php if(empty($meds)):?>
    <tr><td colspan="9" style="text-align:center;padding:32px;color:var(--muted)">Chưa có dữ liệu</td></tr>
    <?php else: foreach($meds as $m):
      $lowStock=($m['ton_kho']<10);
      $expired=$m['han_su_dung']&&strtotime($m['han_su_dung'])<time();
      $sbMap=['ok'=>'badge-green','low'=>'badge-amber','empty'=>'badge-rose'];
      $slMap=['ok'=>'Còn hàng','low'=>'Sắp hết','empty'=>'Hết hàng'];
      $sb=$sbMap[$m['trang_thai']]??'badge-gray';
      $sl=$slMap[$m['trang_thai']]??$m['trang_thai'];
    ?>
    <tr>
      <td style="font-weight:700;color:var(--p-dk)"><?=e($m['ma_thuoc'])?></td>
      <td style="font-weight:600"><?=e($m['ten_thuoc'])?></td>
      <td style="color:var(--muted);font-size:.82rem"><?=e($m['loai']??'—')?></td>
      <td><?=e($m['don_vi']??'—')?></td>
      <td style="font-weight:700;color:#059669"><?=number_format($m['gia_ban'],0,',','.')?>đ</td>
      <td><span style="font-weight:700;color:<?=$lowStock?'var(--rose)':'var(--ink)'?>"><?=$m['ton_kho']?><?=$lowStock?' ⚠️':''?></span></td>
      <td style="font-size:.8rem;color:<?=$expired?'var(--rose)':'var(--muted)'?>"><?=$m['han_su_dung']?date('d/m/Y',strtotime($m['han_su_dung'])):'—'?><?=$expired?' (HH)':''?></td>
      <td><span class="badge <?=$sb?>"><?=$sl?></span></td>
      <td style="display:flex;gap:6px">
        <a href="?edit=<?=$m['id']?>" class="btn-sm btn-sm-primary">Sửa</a>
        <form method="POST" style="display:inline">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="mid" value="<?=$m['id']?>">
          <button type="submit" data-confirm="Xóa thuốc này?" class="btn-sm btn-sm-danger">Xóa</button>
        </form>
      </td>
    </tr>
    <?php endforeach;endif;?>
    </tbody>
  </table>
</div>

<!-- Add Modal -->
<div id="addModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;align-items:center;justify-content:center">
<div style="background:#fff;border-radius:20px;padding:28px;width:100%;max-width:560px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.25)">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h3 style="font-size:1rem;font-weight:700">Thêm thuốc mới</h3>
    <button onclick="document.getElementById('addModal').style.display='none'" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--muted)">×</button>
  </div>
  <form method="POST">
    <input type="hidden" name="action" value="add">
    <div class="form-grid-2">
      <div class="app-fg"><label>Mã thuốc *</label><input type="text" name="ma_thuoc" placeholder="VD: T004" required></div>
      <div class="app-fg"><label>Tên thuốc *</label><input type="text" name="ten_thuoc" required></div>
      <div class="app-fg"><label>Loại thuốc</label><input type="text" name="loai" placeholder="VD: Giảm đau, Kháng sinh"></div>
      <div class="app-fg"><label>Đơn vị</label><input type="text" name="don_vi" placeholder="Hộp / Vỉ / Chai"></div>
      <div class="app-fg"><label>Tồn kho</label><input type="number" name="ton_kho" value="0" min="0"></div>
      <div class="app-fg"><label>Giá nhập (đ)</label><input type="number" name="gia_nhap" value="0" min="0" step="1000"></div>
      <div class="app-fg"><label>Giá bán (đ)</label><input type="number" name="gia_ban" value="0" min="0" step="1000"></div>
      <div class="app-fg"><label>Hạn sử dụng</label><input type="date" name="han_su_dung"></div>
      <div class="app-fg"><label>Trạng thái</label>
        <select name="trang_thai">
          <option value="ok">Còn hàng</option>
          <option value="low">Sắp hết</option>
          <option value="empty">Hết hàng</option>
        </select>
      </div>
    </div>
    <div style="display:flex;gap:10px;margin-top:16px">
      <button type="submit" class="btn-submit" style="flex:1">Thêm thuốc</button>
      <button type="button" onclick="document.getElementById('addModal').style.display='none'" style="flex:1;padding:13px;border:1.5px solid var(--line);border-radius:11px;background:#fff;font-size:.95rem;font-weight:600;cursor:pointer">Hủy</button>
    </div>
  </form>
</div></div>

<?php if($editMed):?>
<div style="display:flex;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;align-items:center;justify-content:center">
<div style="background:#fff;border-radius:20px;padding:28px;width:100%;max-width:560px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.25)">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h3 style="font-size:1rem;font-weight:700">Sửa: <?=e($editMed['ten_thuoc'])?></h3>
    <a href="?" style="font-size:1.3rem;color:var(--muted);text-decoration:none">×</a>
  </div>
  <form method="POST">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="mid" value="<?=$editMed['id']?>">
    <div class="form-grid-2">
      <div class="app-fg"><label>Mã thuốc</label><input type="text" value="<?=e($editMed['ma_thuoc'])?>" disabled style="background:#f8fafc"></div>
      <div class="app-fg"><label>Tên thuốc *</label><input type="text" name="ten_thuoc" value="<?=e($editMed['ten_thuoc'])?>" required></div>
      <div class="app-fg"><label>Loại thuốc</label><input type="text" name="loai" value="<?=e($editMed['loai']??'')?>"></div>
      <div class="app-fg"><label>Đơn vị</label><input type="text" name="don_vi" value="<?=e($editMed['don_vi']??'')?>"></div>
      <div class="app-fg"><label>Tồn kho</label><input type="number" name="ton_kho" value="<?=$editMed['ton_kho']?>" min="0"></div>
      <div class="app-fg"><label>Giá nhập (đ)</label><input type="number" name="gia_nhap" value="<?=$editMed['gia_nhap']?>" min="0" step="1000"></div>
      <div class="app-fg"><label>Giá bán (đ)</label><input type="number" name="gia_ban" value="<?=$editMed['gia_ban']?>" min="0" step="1000"></div>
      <div class="app-fg"><label>Hạn sử dụng</label><input type="date" name="han_su_dung" value="<?=e($editMed['han_su_dung']??'')?>"></div>
      <div class="app-fg"><label>Trạng thái</label>
        <select name="trang_thai">
          <option value="ok" <?=$editMed['trang_thai']==='ok'?'selected':''?>>Còn hàng</option>
          <option value="low" <?=$editMed['trang_thai']==='low'?'selected':''?>>Sắp hết</option>
          <option value="empty" <?=$editMed['trang_thai']==='empty'?'selected':''?>>Hết hàng</option>
        </select>
      </div>
    </div>
    <div style="display:flex;gap:10px;margin-top:16px">
      <button type="submit" class="btn-submit" style="flex:1">Lưu thay đổi</button>
      <a href="?" style="flex:1;padding:13px;border:1.5px solid var(--line);border-radius:11px;background:#fff;font-size:.95rem;font-weight:600;text-align:center;text-decoration:none;color:var(--ink)">Hủy</a>
    </div>
  </form>
</div></div>
<?php endif;?>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
