<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('admin'); $pageTitle='Báo cáo thống kê'; $activePage='reports';

$month=$_GET['month']??date('Y-m');
[$y,$m]=explode('-',$month);

// Stats tháng
$totalRevenue   = db()->val("SELECT COALESCE(SUM(tong_tien),0) FROM hoadon WHERE trang_thai='paid' AND DATE_FORMAT(ngay_tao,'%Y-%m')=?",[$month])??0;
$totalAppts     = db()->val("SELECT COUNT(*) FROM lichhen WHERE DATE_FORMAT(ngay_hen,'%Y-%m')=?",[$month])??0;
$completedAppts = db()->val("SELECT COUNT(*) FROM lichhen WHERE trang_thai='completed' AND DATE_FORMAT(ngay_hen,'%Y-%m')=?",[$month])??0;
$cancelledAppts = db()->val("SELECT COUNT(*) FROM lichhen WHERE trang_thai='cancelled' AND DATE_FORMAT(ngay_hen,'%Y-%m')=?",[$month])??0;
$newPatients    = db()->val("SELECT COUNT(*) FROM nguoidung WHERE vai_tro='patient' AND DATE_FORMAT(ngay_tao,'%Y-%m')=?",[$month])??0;

// Top bác sĩ
$topDocs = db()->all("SELECT d.ho_ten, COUNT(l.id) AS so_lich, SUM(CASE WHEN l.trang_thai='completed' THEN 1 ELSE 0 END) AS da_kham
  FROM lichhen l JOIN nguoidung d ON d.id=l.doctor_id
  WHERE DATE_FORMAT(l.ngay_hen,'%Y-%m')=?
  GROUP BY d.id ORDER BY so_lich DESC LIMIT 5",[$month])??[];

// Lịch hẹn theo chuyên khoa
$byCk = db()->all("SELECT c.ten, COUNT(l.id) AS cnt FROM lichhen l LEFT JOIN chuyenkhoa c ON c.id=l.chuyenkhoa_id WHERE DATE_FORMAT(l.ngay_hen,'%Y-%m')=? GROUP BY l.chuyenkhoa_id ORDER BY cnt DESC",[$month])??[];

// Revenue last 6 months
$rev6 = [];
for($i=5;$i>=0;$i--){
    $d=date('Y-m',strtotime("-$i months"));
    $v=db()->val("SELECT COALESCE(SUM(tong_tien),0) FROM hoadon WHERE trang_thai='paid' AND DATE_FORMAT(ngay_tao,'%Y-%m')=?",[$d])??0;
    $rev6[]=['month'=>$d,'val'=>(float)$v];
}

require ROOT_PATH.'/includes/layout.php';
?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px">
  <div style="font-size:.9rem;color:var(--muted)">Xem báo cáo theo tháng</div>
  <form method="GET" style="display:flex;gap:8px;align-items:center">
    <input type="month" name="month" value="<?=e($month)?>" style="padding:8px 12px;border:1.5px solid var(--line);border-radius:9px;font-size:.88rem;outline:none">
    <button type="submit" style="padding:9px 16px;background:var(--p);color:#fff;border:none;border-radius:9px;font-size:.85rem;font-weight:600;cursor:pointer">Lọc</button>
  </form>
</div>

<!-- KPI -->
<div class="kpi-grid" style="margin-bottom:24px">
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Doanh thu</span><div class="kpi-ico" style="background:#d1fae5">💰</div></div>
    <div class="kpi-num" style="font-size:1.3rem"><?=number_format($totalRevenue,0,',','.')?><span style="font-size:.7rem;font-weight:500">đ</span></div>
    <div class="kpi-trend">Tháng <?=$m.'/'.$y?></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Lịch hẹn</span><div class="kpi-ico" style="background:#e0f2fe">🗓️</div></div>
    <div class="kpi-num"><?=$totalAppts?></div>
    <div class="kpi-trend"><?=$completedAppts?> đã hoàn thành</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Đã hủy</span><div class="kpi-ico" style="background:#fce7f3">❌</div></div>
    <div class="kpi-num"><?=$cancelledAppts?></div>
    <div class="kpi-trend" style="color:var(--rose)"><?=$totalAppts>0?round($cancelledAppts/$totalAppts*100).'%':0?> tỷ lệ hủy</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">BN mới</span><div class="kpi-ico" style="background:#ede9fe">🆕</div></div>
    <div class="kpi-num"><?=$newPatients?></div>
    <div class="kpi-trend">Đăng ký tháng này</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px">
  <!-- Top bác sĩ -->
  <div class="data-table-wrap">
    <div class="data-table-head"><h3>Top bác sĩ tháng <?=$m.'/'.$y?></h3></div>
    <table>
      <thead><tr><th>#</th><th>Bác sĩ</th><th>Lịch hẹn</th><th>Đã khám</th></tr></thead>
      <tbody>
      <?php if(empty($topDocs)):?>
      <tr><td colspan="4" style="text-align:center;padding:24px;color:var(--muted)">Chưa có dữ liệu</td></tr>
      <?php else: foreach($topDocs as $i=>$d):?>
      <tr>
        <td style="font-weight:700;color:var(--muted)"><?=$i+1?></td>
        <td style="font-weight:600">BS. <?=e($d['ho_ten'])?></td>
        <td style="font-weight:700;color:var(--p-dk)"><?=$d['so_lich']?></td>
        <td><span class="badge badge-green"><?=$d['da_kham']?></span></td>
      </tr>
      <?php endforeach;endif;?>
      </tbody>
    </table>
  </div>

  <!-- Theo chuyên khoa -->
  <div class="data-table-wrap">
    <div class="data-table-head"><h3>Lịch hẹn theo chuyên khoa</h3></div>
    <table>
      <thead><tr><th>Chuyên khoa</th><th>Số lượng</th><th>Tỷ lệ</th></tr></thead>
      <tbody>
      <?php if(empty($byCk)):?>
      <tr><td colspan="3" style="text-align:center;padding:24px;color:var(--muted)">Chưa có dữ liệu</td></tr>
      <?php else: $total=array_sum(array_column($byCk,'cnt')); foreach($byCk as $r):$pct=$total>0?round($r['cnt']/$total*100):0;?>
      <tr>
        <td><?=e($r['ten']??'Không rõ')?></td>
        <td style="font-weight:700"><?=$r['cnt']?></td>
        <td>
          <div style="display:flex;align-items:center;gap:8px">
            <div style="flex:1;height:6px;background:#f1f5f9;border-radius:3px"><div style="height:6px;border-radius:3px;background:var(--p);width:<?=$pct?>%"></div></div>
            <span style="font-size:.75rem;color:var(--muted)"><?=$pct?>%</span>
          </div>
        </td>
      </tr>
      <?php endforeach;endif;?>
      </tbody>
    </table>
  </div>
</div>

<!-- Revenue 6 months -->
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:20px">
  <div style="font-weight:700;margin-bottom:16px">Doanh thu 6 tháng gần nhất</div>
  <?php
  $maxVal=max(array_column($rev6,'val')?:[1]);
  foreach($rev6 as $r):
    $pct=$maxVal>0?round($r['val']/$maxVal*100):0;
    $d=explode('-',$r['month']);
  ?>
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px">
    <div style="width:60px;font-size:.78rem;color:var(--muted);text-align:right"><?=$d[1].'/'.$d[0]?></div>
    <div style="flex:1;height:28px;background:#f1f5f9;border-radius:7px;overflow:hidden">
      <div style="height:28px;background:linear-gradient(90deg,var(--p),var(--emerald));border-radius:7px;width:<?=$pct?>%;display:flex;align-items:center;padding-left:8px;transition:width .3s">
        <?php if($pct>15):?><span style="font-size:.72rem;font-weight:700;color:#fff"><?=number_format($r['val'],0,',','.')?></span><?php endif;?>
      </div>
    </div>
    <div style="width:90px;font-size:.78rem;font-weight:700;color:var(--p-dk)"><?=number_format($r['val'],0,',','.')?>đ</div>
  </div>
  <?php endforeach;?>
</div>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
