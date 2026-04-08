<?php
define('ROOT_PATH', dirname(__DIR__,2));
define('ROOT_URL',  '');
require_once ROOT_PATH.'/config/bootstrap.php';
$user = auth('admin');

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';

// Stats
$totalUsers    = db()->val("SELECT COUNT(*) FROM nguoidung WHERE trang_thai='active'") ?? 0;
$totalDoctors  = db()->val("SELECT COUNT(*) FROM nguoidung WHERE vai_tro='doctor' AND trang_thai='active'") ?? 0;
$totalPatients = db()->val("SELECT COUNT(*) FROM nguoidung WHERE vai_tro='patient' AND trang_thai='active'") ?? 0;
$todayAppts    = db()->val("SELECT COUNT(*) FROM lichhen WHERE DATE(ngay_hen)=CURDATE()") ?? 0;
$waitingAppts  = db()->val("SELECT COUNT(*) FROM lichhen WHERE trang_thai='waiting'") ?? 0;
$totalMeds     = db()->val("SELECT COUNT(*) FROM thuoc") ?? 0;

// Recent appointments
$recentAppts = db()->all(
  "SELECT l.*, p.ho_ten AS patient_name, d.ho_ten AS doctor_name
   FROM lichhen l
   JOIN nguoidung p ON p.id=l.patient_id
   JOIN nguoidung d ON d.id=l.doctor_id
   ORDER BY l.ngay_tao DESC LIMIT 8"
) ?? [];

require ROOT_PATH.'/includes/layout.php';
?>

<?php
$flashOk  = getFlash('success');
$flashErr = getFlash('error');
if ($flashOk)  echo "<div class='flash-success'>✅ {$flashOk}</div>";
if ($flashErr) echo "<div class='flash-error'>⚠️ {$flashErr}</div>";
?>

<!-- KPI -->
<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-top">
      <span class="kpi-label">Tổng người dùng</span>
      <div class="kpi-ico" style="background:#e0f2fe">👥</div>
    </div>
    <div class="kpi-num"><?= $totalUsers ?></div>
    <div class="kpi-trend">↑ Đang hoạt động</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top">
      <span class="kpi-label">Bác sĩ</span>
      <div class="kpi-ico" style="background:#d1fae5">👨‍⚕️</div>
    </div>
    <div class="kpi-num"><?= $totalDoctors ?></div>
    <div class="kpi-trend">Chuyên khoa đa dạng</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top">
      <span class="kpi-label">Lịch hẹn hôm nay</span>
      <div class="kpi-ico" style="background:#fef3c7">🗓️</div>
    </div>
    <div class="kpi-num"><?= $todayAppts ?></div>
    <div class="kpi-trend" style="color:var(--amber)"><?= $waitingAppts ?> đang chờ</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-top">
      <span class="kpi-label">Danh mục thuốc</span>
      <div class="kpi-ico" style="background:#ede9fe">💊</div>
    </div>
    <div class="kpi-num"><?= $totalMeds ?></div>
    <div class="kpi-trend">Trong kho</div>
  </div>
</div>

<!-- Quick actions -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px">
  <?php
  $actions = [
    ['👤','Thêm người dùng','pages/admin/users.php?action=new','#e0f2fe','#0284c7'],
    ['💊','Thêm thuốc','pages/admin/medicines.php?action=new','#d1fae5','#059669'],
    ['📊','Xem báo cáo','pages/admin/reports.php','#ede9fe','#7c3aed'],
    ['⚙️','Cài đặt','pages/admin/settings.php','#fef3c7','#d97706'],
  ];
  foreach($actions as [$ico,$label,$href,$bg,$color]):
  ?>
  <a href="<?= ROOT_URL ?>/<?= $href ?>" style="background:#fff;border:1px solid var(--line);border-radius:14px;padding:18px;display:flex;align-items:center;gap:12px;transition:all .2s;text-decoration:none" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 20px rgba(0,0,0,.08)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
    <div style="width:42px;height:42px;border-radius:11px;background:<?= $bg ?>;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0"><?= $ico ?></div>
    <span style="font-size:.86rem;font-weight:600;color:<?= $color ?>"><?= $label ?></span>
  </a>
  <?php endforeach; ?>
</div>

<!-- Recent appointments table -->
<div class="data-table-wrap">
  <div class="data-table-head">
    <h3>Lịch hẹn gần đây</h3>
    <div style="display:flex;gap:10px;align-items:center">
      <div class="table-search"><input type="text" placeholder="Tìm kiếm..."></div>
      <a href="<?= ROOT_URL ?>/pages/admin/invoices.php" class="btn-sm btn-sm-primary">Xem tất cả</a>
    </div>
  </div>
  <table>
    <thead>
      <tr>
        <th>Mã</th><th>Bệnh nhân</th><th>Bác sĩ</th><th>Ngày khám</th><th>Giờ</th><th>Trạng thái</th>
      </tr>
    </thead>
    <tbody>
      <?php if(empty($recentAppts)): ?>
      <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:32px">Chưa có dữ liệu</td></tr>
      <?php else: foreach($recentAppts as $a):
        $badgeMap = ['waiting'=>['badge-amber','Chờ xác nhận'],'confirmed'=>['badge-blue','Đã xác nhận'],'cancelled'=>['badge-rose','Đã hủy'],'completed'=>['badge-green','Đã khám']];
        [$bc,$bl] = $badgeMap[$a['trang_thai']] ?? ['badge-gray','Không rõ'];
      ?>
      <tr>
        <td><span style="font-weight:700;color:var(--p-dk)">LH-<?= str_pad($a['id'],4,'0',STR_PAD_LEFT) ?></span></td>
        <td><?= e($a['patient_name']) ?></td>
        <td><?= e($a['doctor_name']) ?></td>
        <td><?= date('d/m/Y', strtotime($a['ngay_hen'])) ?></td>
        <td><?= substr($a['gio_hen'],0,5) ?></td>
        <td><span class="badge <?= $bc ?>"><?= $bl ?></span></td>
      </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
