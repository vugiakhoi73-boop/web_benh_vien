<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('patient'); $pageTitle='Lịch sử khám bệnh'; $activePage='history';
$pid=$user['id'];

if(isset($_GET['cancel'])){
    $id=intval($_GET['cancel']);
    if(db()->one("SELECT id FROM lichhen WHERE id=? AND patient_id=? AND trang_thai='waiting' LIMIT 1",[$id,$pid])){
        db()->exec("UPDATE lichhen SET trang_thai='cancelled' WHERE id=?",[$id]);
        flash('success','Đã hủy lịch hẹn thành công.');
    }
    redirect('/pages/patient/history.php');
}

$filter=$_GET['status']??'all';
$sql="SELECT l.*,d.ho_ten AS dname,d.chuyen_khoa AS spec FROM lichhen l JOIN nguoidung d ON d.id=l.doctor_id WHERE l.patient_id=?";
$params=[$pid];
if($filter!=='all'){$sql.=" AND l.trang_thai=?";$params[]=$filter;}
$sql.=" ORDER BY l.ngay_hen DESC,l.gio_hen DESC";
$appts=db()->all($sql,$params)??[];
require ROOT_PATH.'/includes/layout.php';
?>
<?php $f=getFlash('success');if($f)echo "<div class='flash-success'>✅ {$f}</div>";?>
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
<?php foreach(['all'=>'Tất cả','waiting'=>'Chờ xác nhận','confirmed'=>'Đã xác nhận','completed'=>'Đã khám','cancelled'=>'Đã hủy'] as $v=>$l):$a=$filter===$v;?>
<a href="?status=<?=$v?>" style="padding:8px 16px;border-radius:9px;font-size:.83rem;font-weight:600;text-decoration:none;background:<?=$a?'var(--p)':'#fff'?>;color:<?=$a?'#fff':'var(--muted)'?>;border:1.5px solid <?=$a?'var(--p)':'var(--line)'?>"><?=$l?></a>
<?php endforeach;?>
<a href="<?=ROOT_URL?>/pages/patient/appointment.php" style="margin-left:auto;padding:8px 18px;border-radius:9px;font-size:.83rem;font-weight:700;background:linear-gradient(135deg,var(--p),var(--p-dk));color:#fff;text-decoration:none">+ Đặt lịch mới</a>
</div>
<?php if(empty($appts)):?>
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:60px;text-align:center;color:var(--muted)">
<div style="font-size:3rem;margin-bottom:14px">📋</div>
<div style="font-weight:600;font-size:1rem;margin-bottom:8px;color:var(--ink)">Chưa có lịch hẹn nào</div>
<a href="<?=ROOT_URL?>/pages/patient/appointment.php" class="btn-sm btn-sm-primary" style="font-size:.88rem;padding:10px 20px">+ Đặt lịch khám</a>
</div>
<?php else:
$bm=['waiting'=>['badge-amber','Chờ xác nhận'],'confirmed'=>['badge-blue','Đã xác nhận'],'completed'=>['badge-green','Đã khám'],'cancelled'=>['badge-rose','Đã hủy']];
foreach($appts as $a):[$bc,$bl]=$bm[$a['trang_thai']]??['badge-gray','?'];$dp=explode('-',$a['ngay_hen']);?>
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:20px;margin-bottom:14px;display:flex;align-items:center;gap:20px">
<div style="width:58px;height:64px;border-radius:13px;background:var(--p-lt);display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0">
<div style="font-size:1.5rem;font-weight:800;color:var(--p-dk);line-height:1"><?=$dp[2]?></div>
<div style="font-size:.7rem;color:var(--muted);margin-top:2px"><?=date('M Y',strtotime($a['ngay_hen']))?></div>
</div>
<div style="flex:1;min-width:0">
<div style="display:flex;align-items:center;gap:10px;margin-bottom:4px">
<span style="font-weight:700;font-size:.95rem">BS. <?=e($a['dname'])?></span>
<span class="badge <?=$bc?>"><?=$bl?></span>
</div>
<div style="font-size:.8rem;color:var(--muted);margin-bottom:4px"><?=e($a['spec']??'')?> · <?=substr($a['gio_hen'],0,5)?> · <strong style="color:var(--p-dk)">LH-<?=str_pad($a['id'],4,'0',STR_PAD_LEFT)?></strong></div>
<?php if($a['ly_do']):?><div style="font-size:.78rem;color:var(--muted);font-style:italic">"<?=e(mb_strimwidth($a['ly_do'],0,80,'...','UTF-8'))?>"</div><?php endif;?>
</div>
<div style="display:flex;gap:8px;flex-shrink:0">
<?php if($a['trang_thai']==='waiting'):?>
<a href="?cancel=<?=$a['id']?>" data-confirm="Bạn có chắc muốn hủy lịch hẹn này?" class="btn-sm btn-sm-danger">Hủy lịch</a>
<?php endif;?>
</div>
</div>
<?php endforeach;endif;?>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>