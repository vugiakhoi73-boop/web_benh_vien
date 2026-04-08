<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('admin'); $pageTitle='Quản lý hóa đơn'; $activePage='invoices';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=trim($_POST['action']??'');
    $hid=intval($_POST['hid']??0);
    if($action==='update_status'&&$hid){
        $status=trim($_POST['trang_thai']??'');
        if(in_array($status,['pending','paid','cancelled'])){
            db()->exec("UPDATE hoadon SET trang_thai=? WHERE id=?",[$status,$hid]);
            flash('success','Cập nhật trạng thái hóa đơn thành công.');
        }
        redirect('/pages/admin/invoices.php');
    }
    if($action==='add'){
        $pid=intval($_POST['patient_id']??0);
        $lid=intval($_POST['lichhen_id']??0)?:null;
        $tienKham=floatval($_POST['tien_kham']??0);
        $tienThuoc=floatval($_POST['tien_thuoc']??0);
        $tongTien=$tienKham+$tienThuoc;
        $phuongThuc=trim($_POST['phuong_thuc']??'cash');
        $maHD='HD'.date('ymd').rand(10,99);
        if($pid){
            db()->insert("INSERT INTO hoadon (ma_hd,patient_id,lichhen_id,tien_kham,tien_thuoc,tong_tien,phuong_thuc,trang_thai) VALUES (?,?,?,?,?,?,?,'pending')",
                [$maHD,$pid,$lid,$tienKham,$tienThuoc,$tongTien,$phuongThuc]);
            flash('success',"Tạo hóa đơn $maHD thành công.");
        }
        redirect('/pages/admin/invoices.php');
    }
}

$filter=$_GET['status']??'all';
$sql="SELECT h.*,p.ho_ten AS pname FROM hoadon h JOIN nguoidung p ON p.id=h.patient_id WHERE 1";
$params=[];
if($filter!=='all'){$sql.=" AND h.trang_thai=?";$params[]=$filter;}
$sql.=" ORDER BY h.ngay_tao DESC";
$invoices=db()->all($sql,$params)??[];
$patients=db()->all("SELECT id,ho_ten FROM nguoidung WHERE vai_tro='patient' AND trang_thai='active' ORDER BY ho_ten")??[];
require ROOT_PATH.'/includes/layout.php';
?>
<?php $f=getFlash('success');if($f)echo "<div class='flash-success'>✅ {$f}</div>";?>

<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;align-items:center">
  <?php foreach(['all'=>'Tất cả','pending'=>'Chờ thanh toán','paid'=>'Đã thanh toán','cancelled'=>'Đã hủy'] as $v=>$l):$a=$filter===$v;?>
  <a href="?status=<?=$v?>" style="padding:7px 14px;border-radius:9px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?=$a?'var(--p)':'#fff'?>;color:<?=$a?'#fff':'var(--muted)'?>;border:1.5px solid <?=$a?'var(--p)':'var(--line)'?>"><?=$l?></a>
  <?php endforeach;?>
  <button onclick="document.getElementById('addModal').style.display='flex'" style="margin-left:auto;padding:9px 18px;border-radius:9px;font-size:.83rem;font-weight:700;background:linear-gradient(135deg,var(--p),var(--p-dk));color:#fff;border:none;cursor:pointer">+ Tạo hóa đơn</button>
</div>

<div class="data-table-wrap">
  <div class="data-table-head"><h3>Danh sách hóa đơn (<?=count($invoices)?>)</h3></div>
  <table>
    <thead><tr><th>Mã HD</th><th>Bệnh nhân</th><th>Tiền khám</th><th>Tiền thuốc</th><th>Tổng tiền</th><th>Phương thức</th><th>Ngày tạo</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
    <tbody>
    <?php if(empty($invoices)):?>
    <tr><td colspan="9" style="text-align:center;padding:32px;color:var(--muted)">Chưa có hóa đơn</td></tr>
    <?php else: foreach($invoices as $h):
      $sb=['pending'=>'badge-amber','paid'=>'badge-green','cancelled'=>'badge-rose'][$h['trang_thai']]??'badge-gray';
      $sl=['pending'=>'Chờ TT','paid'=>'Đã thanh toán','cancelled'=>'Đã hủy'][$h['trang_thai']]??'?';
      $pm=['cash'=>'💵 Tiền mặt','transfer'=>'🏦 Chuyển khoản','card'=>'💳 Thẻ'][$h['phuong_thuc']]??$h['phuong_thuc'];
    ?>
    <tr>
      <td style="font-weight:700;color:var(--p-dk)"><?=e($h['ma_hd'])?></td>
      <td><?=e($h['pname'])?></td>
      <td><?=number_format($h['tien_kham'],0,',','.')?>đ</td>
      <td><?=number_format($h['tien_thuoc'],0,',','.')?>đ</td>
      <td style="font-weight:700;color:#059669"><?=number_format($h['tong_tien'],0,',','.')?>đ</td>
      <td style="font-size:.8rem"><?=$pm?></td>
      <td style="font-size:.8rem;color:var(--muted)"><?=date('d/m/Y',strtotime($h['ngay_tao']))?></td>
      <td><span class="badge <?=$sb?>"><?=$sl?></span></td>
      <td>
        <?php if($h['trang_thai']==='pending'):?>
        <form method="POST" style="display:inline">
          <input type="hidden" name="action" value="update_status">
          <input type="hidden" name="hid" value="<?=$h['id']?>">
          <input type="hidden" name="trang_thai" value="paid">
          <button type="submit" class="btn-sm btn-sm-success">✓ Xác nhận TT</button>
        </form>
        <?php endif;?>
      </td>
    </tr>
    <?php endforeach;endif;?>
    </tbody>
  </table>
</div>

<!-- Add Modal -->
<div id="addModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;align-items:center;justify-content:center">
<div style="background:#fff;border-radius:20px;padding:28px;width:100%;max-width:480px;box-shadow:0 20px 60px rgba(0,0,0,.25)">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h3 style="font-size:1rem;font-weight:700">Tạo hóa đơn mới</h3>
    <button onclick="document.getElementById('addModal').style.display='none'" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--muted)">×</button>
  </div>
  <form method="POST">
    <input type="hidden" name="action" value="add">
    <div class="app-fg"><label>Bệnh nhân *</label>
      <select name="patient_id" required>
        <option value="">-- Chọn bệnh nhân --</option>
        <?php foreach($patients as $p):?><option value="<?=$p['id']?>"><?=e($p['ho_ten'])?></option><?php endforeach;?>
      </select>
    </div>
    <div class="form-grid-2">
      <div class="app-fg"><label>Tiền khám (đ)</label><input type="number" name="tien_kham" value="150000" min="0" step="10000" oninput="calcTotal(this)"></div>
      <div class="app-fg"><label>Tiền thuốc (đ)</label><input type="number" name="tien_thuoc" value="0" min="0" step="10000" oninput="calcTotal(this)"></div>
    </div>
    <div class="app-fg"><label>Phương thức thanh toán</label>
      <select name="phuong_thuc">
        <option value="cash">💵 Tiền mặt</option>
        <option value="transfer">🏦 Chuyển khoản</option>
        <option value="card">💳 Thẻ</option>
      </select>
    </div>
    <div style="background:var(--frost);border-radius:10px;padding:12px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center">
      <span style="font-size:.85rem;color:var(--muted)">Tổng tiền:</span>
      <span id="totalDisplay" style="font-weight:700;font-size:1rem;color:#059669">150,000đ</span>
    </div>
    <div style="display:flex;gap:10px">
      <button type="submit" class="btn-submit" style="flex:1">Tạo hóa đơn</button>
      <button type="button" onclick="document.getElementById('addModal').style.display='none'" style="flex:1;padding:13px;border:1.5px solid var(--line);border-radius:11px;background:#fff;font-size:.95rem;font-weight:600;cursor:pointer">Hủy</button>
    </div>
  </form>
</div></div>
<script>
function calcTotal(){
  const kham=parseFloat(document.querySelector('[name=tien_kham]').value)||0;
  const thuoc=parseFloat(document.querySelector('[name=tien_thuoc]').value)||0;
  document.getElementById('totalDisplay').textContent=new Intl.NumberFormat('vi-VN').format(kham+thuoc)+'đ';
}
</script>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
