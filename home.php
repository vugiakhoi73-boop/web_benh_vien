<?php
define('ROOT_PATH', __DIR__);
define('ROOT_URL',  '');
require_once ROOT_PATH.'/config/bootstrap.php';
if (logged()) redirect('/pages/'.myRole().'/dashboard.php');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>MediCare Pro — Hệ thống quản lý y tế thông minh</title>
<link rel="stylesheet" href="<?= ROOT_URL ?>/assets/css/app.css">
</head>
<body>

<!-- NAV -->
<nav class="pub-nav">
  <div class="pub-nav-inner">
    <a href="home.php" class="nav-logo">
      <div class="nav-logo-ico">🏥</div>
      <span class="nav-logo-text">MediCare Pro</span>
    </a>
    <div class="nav-links">
      <a href="home.php">Trang chủ</a>
      <a href="public/doctors.php">Bác sĩ</a>
      <a href="public/about.php">Giới thiệu</a>
      <a href="public/services.php">Dịch vụ</a>
    </div>
    <div class="nav-actions">
      <a href="login.php" class="btn-ghost">Đăng nhập</a>
      <a href="login.php?tab=register" class="btn-primary">🚀 Đăng ký</a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-inner">
    <div>
      <div class="hero-badge">🟢 Hệ thống đang hoạt động 24/7</div>
      <h1>Chăm sóc sức khoẻ<br><span class="grad">thông minh hơn</span></h1>
      <p class="hero-desc">MediCare Pro kết nối bệnh nhân với bác sĩ, số hóa toàn bộ quy trình khám chữa bệnh — từ đặt lịch đến hồ sơ điện tử và kê đơn thuốc.</p>
      <div class="hero-actions">
        <a href="login.php?tab=register" class="hero-btn-main">🚀 Bắt đầu miễn phí</a>
        <a href="public/about.php" class="hero-btn-sec">Tìm hiểu thêm →</a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat"><div class="hero-stat-num">500+</div><div class="hero-stat-lbl">Bệnh nhân tin dùng</div></div>
        <div class="hero-stat"><div class="hero-stat-num">20+</div><div class="hero-stat-lbl">Bác sĩ chuyên khoa</div></div>
        <div class="hero-stat"><div class="hero-stat-num">6</div><div class="hero-stat-lbl">Chuyên khoa y tế</div></div>
      </div>
    </div>
    <div class="hero-visual">
      <div style="position:relative">
        <div class="vis-float">
          <div class="vis-float-ico">✅</div>
          <div>
            <div class="vis-float-title">Đặt lịch thành công</div>
            <div class="vis-float-sub">Mã LH-0042 · 08:30 hôm nay</div>
          </div>
        </div>
        <div class="vis-card">
          <div class="vis-card-head">
            <div class="doc-avatar">NA</div>
            <div>
              <div class="vis-doc-name">BS. Nguyễn Văn An</div>
              <div class="vis-doc-spec">Nội tim mạch · ⭐ 4.9</div>
            </div>
          </div>
          <div class="slot-label">Lịch khám hôm nay</div>
          <div class="slot-grid">
            <?php
            $slots = ['08:00','08:30','09:00','09:30','10:00','10:30','13:30','14:00','14:30','15:00','15:30','16:00'];
            $taken = ['08:00','09:30','10:30','14:00'];
            foreach($slots as $s):
            ?>
            <div class="slot <?= in_array($s,$taken)?'taken':'' ?>"><?= $s ?></div>
            <?php endforeach; ?>
          </div>
          <div class="vis-mini">
            <div class="vis-mini-card"><div class="vis-mini-num">12</div><div class="vis-mini-lbl">Lịch hôm nay</div></div>
            <div class="vis-mini-card"><div class="vis-mini-num">8</div><div class="vis-mini-lbl">Slot trống</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES -->
<section class="section" style="background:#fff">
  <div class="section-inner">
    <div class="section-head-flex">
      <div>
        <span class="section-pill pill-blue">Dịch vụ</span>
        <h2 class="section-title">Tất cả trong một nền tảng</h2>
        <p class="section-sub">Từ đặt lịch đến kê đơn thuốc — MediCare Pro số hóa toàn bộ quy trình y tế.</p>
      </div>
    </div>
    <div class="svc-grid">
      <?php
      $svcs = [
        ['🗓️','#e0f2fe','Đặt lịch trực tuyến','Chọn chuyên khoa, bác sĩ và giờ khám trong vài bước. Nhận mã xác nhận ngay lập tức.'],
        ['📋','#dbeafe','Hồ sơ bệnh án điện tử','Bác sĩ ghi chẩn đoán, triệu chứng và tiền sử bệnh lý. Bệnh nhân truy cập bất cứ lúc nào.'],
        ['💊','#d1fae5','Kê đơn thuốc điện tử','Tra cứu thuốc trong kho, tạo đơn điện tử và gửi cho bệnh nhân không cần giấy tờ.'],
        ['💰','#fef9c3','Thanh toán & Hóa đơn','Tính toán chi phí tự động và xuất hóa đơn điện tử cho từng lần khám bệnh.'],
        ['📊','#ede9fe','Báo cáo thống kê','Theo dõi doanh thu, lượt khám và xu hướng bệnh tật theo thời gian thực.'],
        ['🔐','#fce7f3','Bảo mật & Phân quyền','Ba vai trò độc lập với giao diện và quyền truy cập riêng biệt, mã hóa an toàn.'],
      ];
      foreach($svcs as [$ico,$bg,$title,$desc]):
      ?>
      <div class="card card-p">
        <div class="svc-ico" style="background:<?= $bg ?>"><?= $ico ?></div>
        <div class="svc-title"><?= $title ?></div>
        <p class="svc-desc"><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section" id="howitworks">
  <div class="section-inner">
    <div style="text-align:center;margin-bottom:0">
      <span class="section-pill pill-green">Quy trình</span>
      <h2 class="section-title" style="margin:0 auto 12px">Chỉ 4 bước đơn giản</h2>
      <p class="section-sub" style="margin:0 auto">Từ đăng ký đến hoàn thành lịch khám nhanh chóng và dễ dàng.</p>
    </div>
    <div class="steps-grid">
      <?php
      $steps = [
        ['1','Tạo tài khoản','Đăng ký với email và mật khẩu, chọn vai trò phù hợp'],
        ['2','Chọn bác sĩ & giờ','Tìm bác sĩ theo chuyên khoa và đặt slot giờ phù hợp'],
        ['3','Đến khám bệnh','Bác sĩ xác nhận và ghi nhận kết quả khám vào hồ sơ'],
        ['4','Nhận đơn thuốc','Xem đơn thuốc điện tử và hóa đơn trực tiếp trên app'],
      ];
      foreach($steps as [$n,$title,$desc]):
      ?>
      <div class="step">
        <div class="step-num"><?= $n ?></div>
        <h4><?= $title ?></h4>
        <p><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ROLES -->
<section class="section" style="background:#fff">
  <div class="section-inner">
    <span class="section-pill pill-violet">Vai trò</span>
    <h2 class="section-title">Dành cho mọi người</h2>
    <p class="section-sub">Ba nhóm người dùng với giao diện và chức năng được thiết kế riêng biệt.</p>
    <div class="roles-grid" style="margin-top:48px">
      <div class="role-card rc-admin">
        <div class="role-ico">⚙️</div>
        <span class="role-tag">Quản trị viên</span>
        <h3>Admin</h3>
        <ul>
          <li>Quản lý toàn bộ tài khoản hệ thống</li>
          <li>Quản lý kho thuốc & danh mục</li>
          <li>Xử lý thanh toán & hóa đơn</li>
          <li>Báo cáo thống kê doanh thu</li>
          <li>Cài đặt & phân quyền hệ thống</li>
        </ul>
        <a href="login.php?role=admin" class="role-cta">Đăng nhập Admin →</a>
      </div>
      <div class="role-card rc-doctor">
        <div class="role-ico">👨‍⚕️</div>
        <span class="role-tag">Bác sĩ</span>
        <h3>Doctor</h3>
        <ul>
          <li>Xem & xác nhận lịch hẹn mỗi ngày</li>
          <li>Lập hồ sơ bệnh án điện tử</li>
          <li>Kê đơn thuốc cho bệnh nhân</li>
          <li>Theo dõi tiến trình điều trị</li>
          <li>Quản lý hồ sơ cá nhân</li>
        </ul>
        <a href="login.php?role=doctor" class="role-cta">Đăng nhập Bác sĩ →</a>
      </div>
      <div class="role-card rc-patient">
        <div class="role-ico">🧑‍⚕️</div>
        <span class="role-tag">Bệnh nhân</span>
        <h3>Patient</h3>
        <ul>
          <li>Đặt lịch khám trực tuyến</li>
          <li>Xem lịch sử khám & đơn thuốc</li>
          <li>Theo dõi trạng thái lịch hẹn</li>
          <li>Xem hóa đơn điện tử</li>
          <li>Cập nhật hồ sơ sức khoẻ</li>
        </ul>
        <a href="login.php?tab=register" class="role-cta">Đăng ký ngay →</a>
      </div>
    </div>
  </div>
</section>

<!-- DOCTORS -->
<section class="section">
  <div class="section-inner">
    <div class="section-head-flex">
      <div>
        <span class="section-pill pill-blue">Đội ngũ</span>
        <h2 class="section-title">Bác sĩ chuyên khoa</h2>
        <p class="section-sub">Đội ngũ bác sĩ giàu kinh nghiệm, tận tâm với từng bệnh nhân.</p>
      </div>
      <a href="public/doctors.php" class="btn-ghost">Xem tất cả →</a>
    </div>
    <div class="docs-grid">
      <?php
      $doctors = [
        ['NA','Nguyễn Văn An','Nội tim mạch','12 năm · ⭐ 4.9','Thứ 2-6'],
        ['TB','Trần Thị Bình','Nhi khoa','8 năm · ⭐ 4.8','Thứ 3-7'],
        ['LC','Lê Minh Cường','Xét nghiệm','10 năm · ⭐ 4.7','Thứ 2-5'],
        ['PD','Phạm Hoàng Duy','Nội tổng quát','6 năm · ⭐ 4.9','Thứ 2-6'],
      ];
      foreach($doctors as [$init,$name,$spec,$meta,$days]):
      ?>
      <div class="card card-p doc-card">
        <div class="doc-ava"><?= $init ?></div>
        <div class="doc-name">BS. <?= $name ?></div>
        <div class="doc-spec"><?= $spec ?></div>
        <div class="doc-meta"><?= $meta ?></div>
        <span class="doc-badge">📅 <?= $days ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section testi-section">
  <div class="section-inner">
    <span class="section-pill" style="background:rgba(14,165,233,.15);color:#38bdf8">Đánh giá</span>
    <h2 class="section-title" style="color:#fff">Người dùng nói gì</h2>
    <div class="testi-grid">
      <?php
      $testis = [
        ['Giao diện rất dễ dùng, tôi đặt được lịch chỉ trong 2 phút. Bác sĩ rất tận tâm!','Nguyễn Thị Hoa','Bệnh nhân · TP.HCM'],
        ['Hồ sơ bệnh án điện tử giúp tôi theo dõi bệnh nhân hiệu quả hơn rất nhiều.','BS. Trần Minh Tuấn','Bác sĩ nội khoa'],
        ['Thống kê doanh thu và lượt khám theo tuần rất tiện, giúp tôi quản lý tốt hơn.','Lê Văn Quản','Admin phòng khám'],
      ];
      foreach($testis as [$text,$name,$role]):
      ?>
      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p class="testi-text">"<?= $text ?>"</p>
        <div class="testi-author">
          <div class="testi-ava"><?= mb_substr($name,0,1,'UTF-8') ?></div>
          <div><div class="testi-name"><?= $name ?></div><div class="testi-role"><?= $role ?></div></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <h2>Sẵn sàng bắt đầu?</h2>
  <p>Đăng ký miễn phí và trải nghiệm hệ thống quản lý y tế thông minh nhất.</p>
  <div class="cta-btns">
    <a href="login.php?tab=register" class="cta-btn-wh">🚀 Đăng ký miễn phí</a>
    <a href="login.php" class="cta-btn-out">Đăng nhập</a>
  </div>
</section>

<!-- FOOTER -->
<footer class="site-footer">
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="logo">
        <div class="logo-ico">🏥</div>
        <span class="logo-text">MediCare Pro</span>
      </div>
      <p>Hệ thống quản lý y tế trực tuyến, kết nối bệnh nhân và bác sĩ một cách thông minh và hiệu quả.</p>
    </div>
    <div class="footer-col">
      <h5>Dịch vụ</h5>
      <ul>
        <li><a href="#">Đặt lịch khám</a></li>
        <li><a href="#">Hồ sơ bệnh án</a></li>
        <li><a href="#">Kê đơn thuốc</a></li>
        <li><a href="#">Thanh toán</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h5>Hệ thống</h5>
      <ul>
        <li><a href="login.php">Đăng nhập</a></li>
        <li><a href="login.php?tab=register">Đăng ký</a></li>
        <li><a href="public/about.php">Giới thiệu</a></li>
        <li><a href="public/doctors.php">Bác sĩ</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h5>Liên hệ</h5>
      <ul>
        <li><a href="#">📧 admin@medicare.vn</a></li>
        <li><a href="#">📞 1900 xxxx</a></li>
        <li><a href="#">📍 TP. Hồ Chí Minh</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 MediCare Pro · Được xây dựng bởi Linh · Thảo · Nhi · Thu Duc College of Technology</p>
    <p>PHP 8.3 + MySQL</p>
  </div>
</footer>

<script src="<?= ROOT_URL ?>/assets/js/app.js"></script>
</body>
</html>
