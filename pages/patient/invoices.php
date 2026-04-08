<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('patient'); $pageTitle='Hóa đơn của tôi'; $activePage='invoices';
$pid=$user['id'];

$filter=$_GET['status']??'all';
$sql="SELECT h.*,l.ngay_hen,d.ho_ten AS dname FROM hoadon h LEFT JOIN lichhen l ON l.id=h.lichhen_id LEFT JOIN nguoidung d ON d.id=l.doctor_id WHERE h.patient_id=?";
$params=[$pid];
if($filter!=='all'){$sql.=" AND h.trang_thai=?";$params[]=$filter;}
$sql.=" ORDER BY h.ngay_tao DESC";
$invoices=db()->all($sql,$params)??[];

$tongDaThanhToan=db()->val("SELECT COALESCE(SUM(tong_tien),0) FROM hoadon WHERE patient_id=? AND trang_thai='paid'",[$pid])??0;
$tongChoThanhToan=db()->val("SELECT COALESCE(SUM(tong_tien),0) FROM hoadon WHERE patient_id=? AND trang_thai='pending'",[$pid])??0;
require ROOT_PATH.'/includes/layout.php';
?>

<div class="kpi-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px">
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Tổng hóa đơn</span><div class="kpi-ico" style="background:#e0f2fe">🧾</div></div>
    <div class="kpi-num"><?=count($invoices)?></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Đã thanh toán</span><div class="kpi-ico" style="background:#d1fae5">✅</div></div>
    <div class="kpi-num" style="font-size:1.1rem"><?=number_format($tongDaThanhToan,0,',','.')?>đ</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Chờ thanh toán</span><div class="kpi-ico" style="background:#fef3c7">⏳</div></div>
    <div class="kpi-num" style="font-size:1.1rem;color:<?=$tongChoThanhToan>0?'var(--rose)':'var(--ink)'?>"><?=number_format($tongChoThanhToan,0,',','.')?>đ</div>
  </div>
</div>

<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
  <?php foreach(['all'=>'Tất cả','paid'=>'Đã thanh toán','pending'=>'Chờ thanh toán','cancelled'=>'Đã hủy'] as $v=>$l):$a=$filter===$v;?>
  <a href="?status=<?=$v?>" style="padding:8px 16px;border-radius:9px;font-size:.83rem;font-weight:600;text-decoration:none;background:<?=$a?'var(--p)':'#fff'?>;color:<?=$a?'#fff':'var(--muted)'?>;border:1.5px solid <?=$a?'var(--p)':'var(--line)'?>"><?=$l?></a>
  <?php endforeach;?>
</div>

<?php if(empty($invoices)):?>
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:60px;text-align:center;color:var(--muted)">
  <div style="font-size:3rem;margin-bottom:14px">🧾</div>
  <div style="font-weight:600;font-size:1rem;color:var(--ink)">Chưa có hóa đơn nào</div>
</div>
<?php else: foreach($invoices as $h):
  $sb=['pending'=>'badge-amber','paid'=>'badge-green','cancelled'=>'badge-rose'][$h['trang_thai']]??'badge-gray';
  $sl=['pending'=>'Chờ thanh toán','paid'=>'Đã thanh toán','cancelled'=>'Đã hủy'][$h['trang_thai']]??'?';
  $pm=['cash'=>'💵 Tiền mặt','transfer'=>'🏦 Chuyển khoản','card'=>'💳 Thẻ'][$h['phuong_thuc']]??$h['phuong_thuc'];
?>
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:20px;margin-bottom:14px">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px">
    <div>
      <div style="font-weight:700;font-size:1rem;color:var(--p-dk)"><?=e($h['ma_hd'])?></div>
      <div style="font-size:.8rem;color:var(--muted);margin-top:3px">
        <?=$h['dname']?'BS. '.e($h['dname']).' · ':''?>
        Ngày: <?=date('d/m/Y',strtotime($h['ngay_tao']))?>
      </div>
    </div>
    <span class="badge <?=$sb?>"><?=$sl?></span>
  </div>
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;background:var(--frost);border-radius:10px;padding:14px">
    <div style="text-align:center"><div style="font-size:.72rem;color:var(--muted);margin-bottom:4px">Tiền khám</div><div style="font-weight:700"><?=number_format($h['tien_kham'],0,',','.')?>đ</div></div>
    <div style="text-align:center;border-left:1px solid var(--line);border-right:1px solid var(--line)"><div style="font-size:.72rem;color:var(--muted);margin-bottom:4px">Tiền thuốc</div><div style="font-weight:700"><?=number_format($h['tien_thuoc'],0,',','.')?>đ</div></div>
    <div style="text-align:center"><div style="font-size:.72rem;color:var(--muted);margin-bottom:4px">Tổng cộng</div><div style="font-weight:700;font-size:1.05rem;color:#059669"><?=number_format($h['tong_tien'],0,',','.')?>đ</div></div>
  </div>
  <div style="margin-top:10px;font-size:.8rem;color:var(--muted)"><?=$pm?></div>
</div>
<?php endforeach;endif;?>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
