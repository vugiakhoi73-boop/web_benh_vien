<?php
define('ROOT_PATH', dirname(__DIR__,2));
define('ROOT_URL',  '');
require_once ROOT_PATH.'/config/bootstrap.php';
$user = auth('patient');

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
$pid = $user['id'];

$upcomingAppts = db()->all(
  "SELECT l.*, d.ho_ten AS dname, d.chuyen_khoa AS spec
   FROM lichhen l JOIN nguoidung d ON d.id=l.doctor_id
   WHERE l.patient_id=? AND l.ngay_hen >= CURDATE() AND l.trang_thai NOT IN ('cancelled')
   ORDER BY l.ngay_hen ASC, l.gio_hen ASC LIMIT 3",
  [$pid]
) ?? [];

$totalAppts    = db()->val("SELECT COUNT(*) FROM lichhen WHERE patient_id=?", [$pid]) ?? 0;
$waitingAppts  = db()->val("SELECT COUNT(*) FROM lichhen WHERE patient_id=? AND trang_thai='waiting'", [$pid]) ?? 0;
$completedAppts= db()->val("SELECT COUNT(*) FROM lichhen WHERE patient_id=? AND trang_thai='completed'", [$pid]) ?? 0;

require ROOT_PATH.'/includes/layout.php';
?>

<?php
$flashOk = getFlash('success');
if ($flashOk) echo "<div class='flash-success'>✅ {$flashOk}</div>";
?>

<!-- Welcome banner -->
<div style="background:linear-gradient(135deg,#0ea5e9,#10b981);border-radius:18px;padding:28px 32px;color:#fff;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center">
  <div>
    <div style="font-size:1.25rem;font-weight:700;margin-bottom:6px">Xin chào, <?= e($user['name']) ?> 👋</div>
    <div style="opacity:.8;font-size:.9rem">Chúc bạn một ngày tốt lành. Hãy chăm sóc sức khoẻ của bạn nhé!</div>
  </div>
  <a href="<?= ROOT_URL ?>/pages/patient/appointment.php" style="background:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.35);border-radius:11px;padding:12px 22px;color:#fff;font-size:.88rem;font-weight:700;white-space:nowrap;backdrop-filter:blur(4px)">+ Đặt lịch khám</a>
</div>

<!-- Stats -->
<div class="kpi-grid" style="grid-template-columns:repeat(3,1fr)">
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Tổng lịch hẹn</span><div class="kpi-ico" style="background:#e0f2fe">🗓️</div></div>
    <div class="kpi-num"><?= $totalAppts ?></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Đang chờ</span><div class="kpi-ico" style="background:#fef3c7">⏳</div></div>
    <div class="kpi-num"><?= $waitingAppts ?></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top"><span class="kpi-label">Đã khám</span><div class="kpi-ico" style="background:#d1fae5">✅</div></div>
    <div class="kpi-num"><?= $completedAppts ?></div>
  </div>
</div>

<!-- Upcoming -->
<div class="data-table-wrap" style="margin-top:24px">
  <div class="data-table-head">
    <h3>Lịch hẹn sắp tới</h3>
    <a href="<?= ROOT_URL ?>/pages/patient/history.php" class="btn-sm btn-sm-primary">Xem tất cả</a>
  </div>
  <?php if(empty($upcomingAppts)): ?>
  <div style="padding:40px;text-align:center;color:var(--muted)">
    <div style="font-size:2.5rem;margin-bottom:12px">🗓️</div>
    <div style="font-weight:600;margin-bottom:8px">Chưa có lịch hẹn sắp tới</div>
    <a href="<?= ROOT_URL ?>/pages/patient/appointment.php" class="btn-sm btn-sm-primary">Đặt lịch ngay</a>
  </div>
  <?php else: foreach($upcomingAppts as $a):
    $bm = ['waiting'=>['badge-amber','Chờ xác nhận'],'confirmed'=>['badge-blue','Đã xác nhận']];
    [$bc,$bl] = $bm[$a['trang_thai']] ?? ['badge-gray','?'];
  ?>
  <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:16px">
    <div style="width:52px;height:52px;border-radius:12px;background:var(--p-lt);display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0">
      <div style="font-size:.75rem;font-weight:700;color:var(--p-dk)"><?= date('d', strtotime($a['ngay_hen'])) ?></div>
      <div style="font-size:.65rem;color:var(--muted)"><?= date('M', strtotime($a['ngay_hen'])) ?></div>
    </div>
    <div style="flex:1">
      <div style="font-weight:700;font-size:.9rem">BS. <?= e($a['dname']) ?></div>
      <div style="font-size:.78rem;color:var(--muted)"><?= e($a['spec']) ?> · <?= substr($a['gio_hen'],0,5) ?></div>
    </div>
    <span class="badge <?= $bc ?>"><?= $bl ?></span>
    <?php if($a['trang_thai']==='waiting'): ?>
    <a href="<?= ROOT_URL ?>/pages/patient/history.php?cancel=<?= $a['id'] ?>"
       data-confirm="Bạn có chắc muốn hủy lịch hẹn này?"
       class="btn-sm btn-sm-danger">Hủy</a>
    <?php endif; ?>
  </div>
  <?php endforeach; endif; ?>
</div>

<!-- Quick links -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:20px">
  <a href="<?= ROOT_URL ?>/pages/patient/appointment.php" style="background:#fff;border:1px solid var(--line);border-radius:14px;padding:20px;display:flex;align-items:center;gap:14px;text-decoration:none;transition:all .2s" onmouseover="this.style.boxShadow='var(--sh-md)'" onmouseout="this.style.boxShadow=''">
    <div style="width:46px;height:46px;border-radius:12px;background:var(--p-lt);display:flex;align-items:center;justify-content:center;font-size:1.3rem">🗓️</div>
    <div><div style="font-weight:700;margin-bottom:3px">Đặt lịch khám</div><div style="font-size:.8rem;color:var(--muted)">Chọn bác sĩ và giờ khám</div></div>
  </a>
  <a href="<?= ROOT_URL ?>/pages/patient/history.php" style="background:#fff;border:1px solid var(--line);border-radius:14px;padding:20px;display:flex;align-items:center;gap:14px;text-decoration:none;transition:all .2s" onmouseover="this.style.boxShadow='var(--sh-md)'" onmouseout="this.style.boxShadow=''">
    <div style="width:46px;height:46px;border-radius:12px;background:var(--em-lt);display:flex;align-items:center;justify-content:center;font-size:1.3rem">📋</div>
    <div><div style="font-weight:700;margin-bottom:3px">Lịch sử khám</div><div style="font-size:.8rem;color:var(--muted)">Xem lại các lần khám</div></div>
  </a>
</div>

<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
