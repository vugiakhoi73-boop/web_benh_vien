<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('doctor'); $pageTitle='Quản lý lịch hẹn'; $activePage='appointments';
$did=$user['id'];

// Xác nhận
if(isset($_GET['confirm'])){
    db()->exec("UPDATE lichhen SET trang_thai='confirmed' WHERE id=? AND doctor_id=?",[intval($_GET['confirm']),$did]);
    flash('success','Đã xác nhận lịch hẹn.'); redirect('/pages/doctor/appointments.php'.(isset($_GET['status'])?'?status='.$_GET['status']:''));
}
// Hủy
if(isset($_GET['cancel'])){
    db()->exec("UPDATE lichhen SET trang_thai='cancelled' WHERE id=? AND doctor_id=?",[intval($_GET['cancel']),$did]);
    flash('success','Đã hủy lịch hẹn.'); redirect('/pages/doctor/appointments.php'.(isset($_GET['back'])?'?status='.$_GET['back']:''));
}
// Đã khám xong -> tạo hồ sơ bệnh án luôn
if(isset($_GET['complete'])){
    $lid=intval($_GET['complete']);
    $appt=db()->one("SELECT * FROM lichhen WHERE id=? AND doctor_id=? LIMIT 1",[$lid,$did]);
    if($appt && $appt['trang_thai']==='confirmed'){
        db()->exec("UPDATE lichhen SET trang_thai='completed' WHERE id=?",[$lid]);
        // Tạo hồ sơ bệnh án nếu chưa có
        $existing=db()->one("SELECT id FROM hosobenhan WHERE lichhen_id=? LIMIT 1",[$lid]);
        if(!$existing){
            db()->insert("INSERT INTO hosobenhan (lichhen_id,patient_id,doctor_id,trieu_chung,chan_doan,ngay_kham) VALUES (?,?,?,'','',?)",
                [$lid,$appt['patient_id'],$did,date('Y-m-d')]);
        }
        flash('success','Đã đánh dấu hoàn thành. Vui lòng cập nhật hồ sơ bệnh án.');
        redirect('/pages/doctor/records.php?pid='.$appt['patient_id']);
    }
    redirect('/pages/doctor/appointments.php');
}

$filter=$_GET['status']??'upcoming';
$period=$_GET['period']??'future'; // future | past | all

$sql="SELECT l.*,p.ho_ten AS pname,p.dien_thoai AS pphone FROM lichhen l JOIN nguoidung p ON p.id=l.patient_id WHERE l.doctor_id=?";
$params=[$did];

// Lọc theo thời gian
if($period==='future') { $sql.=" AND l.ngay_hen >= CURDATE()"; }
elseif($period==='past') { $sql.=" AND l.ngay_hen < CURDATE()"; }

// Lọc theo trạng thái
if($filter!=='all'){ $sql.=" AND l.trang_thai=?"; $params[]=$filter; }

$sql.=" ORDER BY ".($period==='past'?"l.ngay_hen DESC":"l.ngay_hen ASC").",l.gio_hen ASC";
$appts=db()->all($sql,$params)??[];

// Đếm badge
$countWaiting=db()->val("SELECT COUNT(*) FROM lichhen WHERE doctor_id=? AND trang_thai='waiting' AND ngay_hen>=CURDATE()",[$did])??0;

require ROOT_PATH.'/includes/layout.php';
?>
<?php $f=getFlash('success'); if($f) echo "<div class='flash-success'>✅ {$f}</div>"; ?>

<!-- Period filter -->
<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:center">
  <div style="font-size:.8rem;font-weight:700;color:var(--muted);margin-right:4px">Thời gian:</div>
  <?php foreach(['future'=>'📅 Sắp tới','past'=>'🕐 Quá khứ','all'=>'Tất cả'] as $v=>$l):$a=$period===$v;?>
  <a href="?period=<?=$v?>&status=<?=$filter?>" style="padding:7px 14px;border-radius:9px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?=$a?'var(--ink)':'#fff'?>;color:<?=$a?'#fff':'var(--muted)'?>;border:1.5px solid <?=$a?'var(--ink)':'var(--line)'?>"><?=$l?></a>
  <?php endforeach;?>
</div>

<!-- Status filter -->
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;align-items:center">
  <div style="font-size:.8rem;font-weight:700;color:var(--muted);margin-right:4px">Trạng thái:</div>
  <?php foreach(['all'=>'Tất cả','waiting'=>'Chờ XN','confirmed'=>'Đã XN','completed'=>'Đã khám','cancelled'=>'Đã hủy'] as $v=>$l):$a=$filter===$v;?>
  <a href="?period=<?=$period?>&status=<?=$v?>" style="padding:7px 14px;border-radius:9px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?=$a?'var(--p)':'#fff'?>;color:<?=$a?'#fff':'var(--muted)'?>;border:1.5px solid <?=$a?'var(--p)':'var(--line)'?>">
    <?=$l?><?=$v==='waiting'&&$countWaiting>0?" <span style='background:#ef4444;color:#fff;border-radius:99px;padding:1px 7px;font-size:.7rem;margin-left:4px'>$countWaiting</span>":''?>
  </a>
  <?php endforeach;?>
</div>

<div class="data-table-wrap">
  <div class="data-table-head">
    <h3>Lịch hẹn <?=$period==='future'?'sắp tới':($period==='past'?'quá khứ':'tất cả')?> (<?=count($appts)?>)</h3>
    <div class="table-search"><input type="text" id="searchInput" placeholder="Tìm bệnh nhân..." oninput="filterTable(this.value)"></div>
  </div>
  <table>
    <thead><tr><th>Mã</th><th>Bệnh nhân</th><th>SĐT</th><th>Ngày khám</th><th>Giờ</th><th>Lý do</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
    <tbody id="apptTable">
    <?php if(empty($appts)){echo "<tr><td colspan='8' style='text-align:center;padding:32px;color:var(--muted)'>Chưa có dữ liệu</td></tr>";}
    else foreach($appts as $a):
      $bm=['waiting'=>['badge-amber','Chờ XN'],'confirmed'=>['badge-blue','Đã XN'],'completed'=>['badge-green','Đã khám'],'cancelled'=>['badge-rose','Đã hủy']];
      [$bc,$bl]=$bm[$a['trang_thai']]??['badge-gray','?'];
      $isPast=strtotime($a['ngay_hen'])<strtotime('today');
    ?>
    <tr class="appt-row">
      <td><strong style="color:var(--p-dk)">LH-<?=str_pad($a['id'],4,'0',STR_PAD_LEFT)?></strong></td>
      <td class="pname"><?=e($a['pname'])?></td>
      <td style="font-size:.8rem;color:var(--muted)"><?=e($a['pphone']??'—')?></td>
      <td style="<?=$isPast?'color:var(--muted)':''?>"><?=date('d/m/Y',strtotime($a['ngay_hen']))?></td>
      <td><strong><?=substr($a['gio_hen'],0,5)?></strong></td>
      <td style="max-width:140px;color:var(--muted);font-size:.82rem"><?=e(mb_strimwidth($a['ly_do']??'—',0,35,'...','UTF-8'))?></td>
      <td><span class="badge <?=$bc?>"><?=$bl?></span></td>
      <td style="display:flex;gap:5px;flex-wrap:wrap">
        <?php if($a['trang_thai']==='waiting'):?>
        <a href="?confirm=<?=$a['id']?>&period=<?=$period?>&status=<?=$filter?>" class="btn-sm btn-sm-success">✓ XN</a>
        <a href="?cancel=<?=$a['id']?>&back=<?=$filter?>" data-confirm="Hủy lịch hẹn này?" class="btn-sm btn-sm-danger">✕</a>
        <?php elseif($a['trang_thai']==='confirmed'):?>
        <a href="?complete=<?=$a['id']?>" data-confirm="Đánh dấu đã khám xong?" class="btn-sm btn-sm-primary">✅ Đã khám</a>
        <a href="?cancel=<?=$a['id']?>&back=<?=$filter?>" data-confirm="Hủy lịch đã xác nhận?" class="btn-sm btn-sm-danger">✕</a>
        <?php endif;?>
        <a href="<?=ROOT_URL?>/pages/doctor/records.php?pid=<?=$a['patient_id']?>" class="btn-sm btn-sm-gray">Hồ sơ</a>
      </td>
    </tr>
    <?php endforeach;?>
    </tbody>
  </table>
</div>
<script>
function filterTable(q){
  q=q.toLowerCase();
  document.querySelectorAll('.appt-row').forEach(r=>{
    r.style.display=r.querySelector('.pname').textContent.toLowerCase().includes(q)?'':'none';
  });
}
</script>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
