<?php
define('ROOT_PATH', dirname(__DIR__,2));
define('ROOT_URL',  '');
require_once ROOT_PATH.'/config/bootstrap.php';
$user = auth('doctor');

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
$did = $user['id'];

$todayAppts   = db()->val("SELECT COUNT(*) FROM lichhen WHERE doctor_id=? AND DATE(ngay_hen)=CURDATE()", [$did]) ?? 0;
$waitingCount = db()->val("SELECT COUNT(*) FROM lichhen WHERE doctor_id=? AND trang_thai='waiting'", [$did]) ?? 0;
$totalPats    = db()->val("SELECT COUNT(DISTINCT patient_id) FROM lichhen WHERE doctor_id=?", [$did]) ?? 0;
$prescCount   = db()->val("SELECT COUNT(*) FROM donthuoc WHERE doctor_id=?", [$did]) ?? 0;

$todayList = db()->all(
  "SELECT l.*, p.ho_ten AS pname FROM lichhen l
   JOIN nguoidung p ON p.id=l.patient_id
   WHERE l.doctor_id=? AND DATE(l.ngay_hen)=CURDATE()
   ORDER BY l.gio_hen ASC LIMIT 10",
  [$did]
) ?? [];

require ROOT_PATH.'/includes/layout.php';
?>

<?php
$flashOk  = getFlash('success');
if ($flashOk) echo "<div class='flash-success'>✅ {$flashOk}</div>";
?>

<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Lịch hôm nay</span><div class="kpi-ico" style="background:#e0f2fe">🗓️</div></div>
    <div class="kpi-num"><?= $todayAppts ?></div>
    <div class="kpi-trend"><?= $waitingCount ?> chờ xác nhận</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Bệnh nhân</span><div class="kpi-ico" style="background:#d1fae5">🧑</div></div>
    <div class="kpi-num"><?= $totalPats ?></div>
    <div class="kpi-trend">Tổng bệnh nhân đã khám</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Đơn thuốc</span><div class="kpi-ico" style="background:#ede9fe">💊</div></div>
    <div class="kpi-num"><?= $prescCount ?></div>
    <div class="kpi-trend">Đã kê từ trước đến nay</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Chuyên khoa</span><div class="kpi-ico" style="background:#fef3c7">⭐</div></div>
    <div class="kpi-num" style="font-size:1rem;padding-top:4px"><?= e($user['spec'] ?: 'Chưa cập nhật') ?></div>
    <div class="kpi-trend"><a href="<?= ROOT_URL ?>/pages/doctor/profile.php" style="color:var(--p)">Cập nhật hồ sơ →</a></div>
  </div>
</div>

<!-- Today schedule -->
<div class="data-table-wrap">
  <div class="data-table-head">
    <h3>Lịch khám hôm nay — <?= date('d/m/Y') ?></h3>
    <a href="<?= ROOT_URL ?>/pages/doctor/appointments.php" class="btn-sm btn-sm-primary">Quản lý lịch hẹn</a>
  </div>
  <table>
    <thead><tr><th>Giờ</th><th>Bệnh nhân</th><th>Lý do khám</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
    <tbody>
      <?php if(empty($todayList)): ?>
      <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:32px">Không có lịch hẹn hôm nay</td></tr>
      <?php else: foreach($todayList as $a):
        $bm = ['waiting'=>['badge-amber','Chờ XN'],'confirmed'=>['badge-blue','Đã XN'],'cancelled'=>['badge-rose','Đã hủy'],'completed'=>['badge-green','Đã khám']];
        [$bc,$bl] = $bm[$a['trang_thai']] ?? ['badge-gray','?'];
      ?>
      <tr>
        <td><strong><?= substr($a['gio_hen'],0,5) ?></strong></td>
        <td><?= e($a['pname']) ?></td>
        <td style="color:var(--muted);max-width:200px"><?= e(mb_strimwidth($a['ly_do']??'—',0,40,'...','UTF-8')) ?></td>
        <td><span class="badge <?= $bc ?>"><?= $bl ?></span></td>
        <td style="display:flex;gap:6px">
          <?php if($a['trang_thai']==='waiting'): ?>
          <a href="<?= ROOT_URL ?>/pages/doctor/appointments.php?confirm=<?= $a['id'] ?>" class="btn-sm btn-sm-success">✓ XN</a>
          <?php endif; ?>
          <a href="<?= ROOT_URL ?>/pages/doctor/records.php?pid=<?= $a['patient_id'] ?>" class="btn-sm btn-sm-primary">Hồ sơ</a>
        </td>
      </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
