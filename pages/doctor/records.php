<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('doctor'); $pageTitle='Hồ sơ bệnh án'; $activePage='records';
$did=$user['id'];

$pid=intval($_GET['pid']??0);

// Xử lý lưu/sửa hồ sơ
if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=trim($_POST['action']??'');
    $trieu_chung=trim($_POST['trieu_chung']??'');
    $chan_doan=trim($_POST['chan_doan']??'');
    $ket_qua=trim($_POST['ket_qua']??'');
    $ghi_chu=trim($_POST['ghi_chu']??'');
    $ngay_kham=trim($_POST['ngay_kham']??date('Y-m-d'));
    $lid=intval($_POST['lichhen_id']??0)?:null;

    if($action==='create'&&$pid){
        db()->insert("INSERT INTO hosobenhan (lichhen_id,patient_id,doctor_id,trieu_chung,chan_doan,ket_qua,ghi_chu,ngay_kham) VALUES (?,?,?,?,?,?,?,?)",
            [$lid,$pid,$did,$trieu_chung,$chan_doan,$ket_qua,$ghi_chu,$ngay_kham]);
        flash('success','Đã tạo hồ sơ bệnh án thành công.');
    } elseif($action==='update'){
        $rid=intval($_POST['rid']??0);
        db()->exec("UPDATE hosobenhan SET trieu_chung=?,chan_doan=?,ket_qua=?,ghi_chu=?,ngay_kham=? WHERE id=? AND doctor_id=?",
            [$trieu_chung,$chan_doan,$ket_qua,$ghi_chu,$ngay_kham,$rid,$did]);
        flash('success','Đã cập nhật hồ sơ bệnh án.');
    }
    redirect('/pages/doctor/records.php?pid='.$pid);
}

$patients=db()->all("SELECT DISTINCT p.id,p.ho_ten,p.dien_thoai,p.ngay_sinh,p.gioi_tinh FROM nguoidung p JOIN lichhen l ON l.patient_id=p.id WHERE l.doctor_id=? ORDER BY p.ho_ten",[$did])??[];
$selPat=$pid ? db()->one("SELECT * FROM nguoidung WHERE id=? LIMIT 1",[$pid]) : null;
$records=$pid ? db()->all("SELECT h.*,l.gio_hen,l.ly_do FROM hosobenhan h LEFT JOIN lichhen l ON l.id=h.lichhen_id WHERE h.patient_id=? AND h.doctor_id=? ORDER BY h.ngay_kham DESC",[$pid,$did]) : [];

// Các lịch hẹn completed của bệnh nhân này để gắn vào hồ sơ mới
$completedAppts=$pid ? db()->all("SELECT l.id,l.ngay_hen,l.gio_hen FROM lichhen l WHERE l.patient_id=? AND l.doctor_id=? AND l.trang_thai='completed' ORDER BY l.ngay_hen DESC",[$pid,$did])??[] : [];

$editRecord=null;
if(isset($_GET['edit'])){$editRecord=db()->one("SELECT * FROM hosobenhan WHERE id=? AND doctor_id=? LIMIT 1",[intval($_GET['edit']),$did]);}

$flashOk=getFlash('success');
require ROOT_PATH.'/includes/layout.php';
?>
<?php if($flashOk)echo "<div class='flash-success'>✅ ".e($flashOk)."</div>";?>

<div style="display:grid;grid-template-columns:260px 1fr;gap:20px;min-height:70vh">

<!-- SIDEBAR bệnh nhân -->
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:16px;align-self:start">
  <div style="font-size:.75rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px">Danh sách bệnh nhân</div>
  <?php if(empty($patients)):?>
  <p style="color:var(--muted);font-size:.82rem;text-align:center;padding:20px 0">Chưa có bệnh nhân nào.</p>
  <?php else: foreach($patients as $p):$sel=($p['id']==$pid);
    $initials=mb_strtoupper(mb_substr($p['ho_ten'],0,1,'UTF-8'),'UTF-8');
  ?>
  <a href="?pid=<?=$p['id']?>" style="display:flex;align-items:center;gap:10px;padding:10px 10px;border-radius:10px;text-decoration:none;margin-bottom:4px;background:<?=$sel?'var(--p-lt)':'transparent'?>;border:1.5px solid <?=$sel?'var(--p)':'transparent'?>;transition:all .15s"
    onmouseover="if(!<?=$sel?1:0?>)this.style.background='var(--frost)'" onmouseout="if(!<?=$sel?1:0?>)this.style.background='transparent'">
    <div style="width:34px;height:34px;border-radius:9px;background:<?=$sel?'var(--p)':'var(--frost)'?>;display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:700;color:<?=$sel?'#fff':'var(--muted)'?>;flex-shrink:0"><?=$initials?></div>
    <div style="min-width:0">
      <div style="font-size:.85rem;font-weight:<?=$sel?'700':'500'?>;color:<?=$sel?'var(--p-dk)':'var(--ink)'?>;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=e($p['ho_ten'])?></div>
      <div style="font-size:.72rem;color:var(--muted)"><?=e($p['dien_thoai']??'')?></div>
    </div>
  </a>
  <?php endforeach;endif;?>
</div>

<!-- MAIN content -->
<div>
<?php if($selPat):?>

  <!-- Patient info card -->
  <div style="background:linear-gradient(135deg,var(--p),var(--emerald));border-radius:16px;padding:20px 24px;margin-bottom:20px;color:#fff;display:flex;align-items:center;gap:20px">
    <div style="width:56px;height:56px;border-radius:14px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:800;flex-shrink:0">
      <?=mb_strtoupper(mb_substr($selPat['ho_ten'],0,1,'UTF-8'),'UTF-8')?>
    </div>
    <div style="flex:1">
      <div style="font-size:1.05rem;font-weight:700"><?=e($selPat['ho_ten'])?></div>
      <div style="opacity:.8;font-size:.82rem;margin-top:3px">
        <?=e($selPat['email'])?>
        <?=$selPat['dien_thoai']?' · '.e($selPat['dien_thoai']):''?>
        <?=$selPat['ngay_sinh']?' · Sinh: '.date('d/m/Y',strtotime($selPat['ngay_sinh'])):''?>
        <?=$selPat['gioi_tinh']?' · '.e($selPat['gioi_tinh']):''?>
      </div>
    </div>
    <div style="display:flex;gap:8px">
      <span style="background:rgba(255,255,255,.2);border-radius:9px;padding:6px 14px;font-size:.8rem;font-weight:600"><?=count($records)?> lần khám</span>
      <button onclick="document.getElementById('newRecordModal').style.display='flex'" style="background:#fff;color:var(--p-dk);border:none;border-radius:9px;padding:8px 16px;font-size:.82rem;font-weight:700;cursor:pointer">+ Thêm hồ sơ</button>
    </div>
  </div>

  <?php if(empty($records)):?>
  <div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:60px;text-align:center;color:var(--muted)">
    <div style="font-size:3rem;margin-bottom:14px">📋</div>
    <div style="font-weight:600;font-size:1rem;color:var(--ink);margin-bottom:8px">Chưa có hồ sơ bệnh án</div>
    <button onclick="document.getElementById('newRecordModal').style.display='flex'" class="btn-sm btn-sm-primary" style="font-size:.88rem;padding:10px 20px">+ Tạo hồ sơ đầu tiên</button>
  </div>
  <?php else: foreach($records as $r):
    $isEdit=($editRecord&&$editRecord['id']==$r['id']);
  ?>
  <div style="background:#fff;border-radius:16px;border:2px solid <?=$isEdit?'var(--p)':'var(--line)'?>;padding:20px;margin-bottom:14px">
    <!-- Header -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid var(--line)">
      <div style="display:flex;align-items:center;gap:12px">
        <div style="width:42px;height:42px;background:var(--p-lt);border-radius:11px;display:flex;flex-direction:column;align-items:center;justify-content:center">
          <div style="font-size:.9rem;font-weight:800;color:var(--p-dk);line-height:1"><?=date('d',strtotime($r['ngay_kham']))?></div>
          <div style="font-size:.6rem;color:var(--muted)"><?=date('M/Y',strtotime($r['ngay_kham']))?></div>
        </div>
        <div>
          <div style="font-weight:700;font-size:.9rem"><?=date('d/m/Y',strtotime($r['ngay_kham']))?><?=$r['gio_hen']?' — '.substr($r['gio_hen'],0,5):''; ?></div>
          <?php if($r['ly_do']):?><div style="font-size:.75rem;color:var(--muted);font-style:italic">Lý do: <?=e(mb_strimwidth($r['ly_do'],0,50,'...','UTF-8'))?></div><?php endif;?>
        </div>
      </div>
      <div style="display:flex;gap:6px">
        <a href="?pid=<?=$pid?>&edit=<?=$r['id']?>#record-<?=$r['id']?>" class="btn-sm btn-sm-primary">✏️ Sửa</a>
        <span class="badge badge-blue">Lần khám</span>
      </div>
    </div>

    <?php if($isEdit):?>
    <!-- Edit form -->
    <form method="POST" id="record-<?=$r['id']?>">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="rid" value="<?=$r['id']?>">
      <div class="form-grid-2">
        <div class="app-fg"><label>Ngày khám</label><input type="date" name="ngay_kham" value="<?=e($r['ngay_kham'])?>"></div>
        <div class="app-fg"><label>Chẩn đoán</label><input type="text" name="chan_doan" value="<?=e($r['chan_doan']??'')?>" placeholder="Nhập chẩn đoán..."></div>
        <div class="app-fg" style="grid-column:1/-1"><label>Triệu chứng</label><textarea name="trieu_chung" rows="2"><?=e($r['trieu_chung']??'')?></textarea></div>
        <div class="app-fg"><label>Kết quả</label><input type="text" name="ket_qua" value="<?=e($r['ket_qua']??'')?>"></div>
        <div class="app-fg"><label>Ghi chú</label><input type="text" name="ghi_chu" value="<?=e($r['ghi_chu']??'')?>"></div>
      </div>
      <div style="display:flex;gap:8px;margin-top:12px">
        <button type="submit" class="btn-submit" style="flex:1">💾 Lưu thay đổi</button>
        <a href="?pid=<?=$pid?>" style="flex:1;padding:13px;border:1.5px solid var(--line);border-radius:11px;background:#fff;font-size:.9rem;font-weight:600;cursor:pointer;text-align:center;text-decoration:none;color:var(--ink)">Hủy</a>
      </div>
    </form>
    <?php else:?>
    <!-- View mode -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
      <?php foreach(['chan_doan'=>['🔬','Chẩn đoán','var(--p-lt)','var(--p-dk)'],'trieu_chung'=>['🤒','Triệu chứng','#fef3c7','#92400e'],'ket_qua'=>['📊','Kết quả','#d1fae5','#065f46'],'ghi_chu'=>['📝','Ghi chú','#f1f5f9','var(--muted)']] as $col=>[$ico,$label,$bg,$clr]):
        if(empty($r[$col]))continue;?>
      <div style="background:<?=$bg?>;border-radius:11px;padding:14px;<?=($col==='trieu_chung'||$col==='ghi_chu')?'grid-column:1/-1':''?>">
        <div style="font-size:.7rem;font-weight:700;color:<?=$clr?>;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px"><?=$ico?> <?=$label?></div>
        <div style="font-size:.88rem;color:var(--ink);line-height:1.5"><?=e($r[$col])?></div>
      </div>
      <?php endforeach;?>
    </div>
    <?php endif;?>
  </div>
  <?php endforeach;endif;?>

<?php else:?>
  <div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:60px;text-align:center;color:var(--muted)">
    <div style="font-size:3rem;margin-bottom:14px">👤</div>
    <div style="font-weight:600;font-size:1rem;color:var(--ink)">Chọn bệnh nhân ở bên trái để xem hồ sơ</div>
  </div>
<?php endif;?>
</div>
</div>

<!-- New Record Modal -->
<?php if($selPat):?>
<div id="newRecordModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;align-items:center;justify-content:center">
<div style="background:#fff;border-radius:20px;padding:28px;width:100%;max-width:540px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.25)">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <div>
      <h3 style="font-size:1rem;font-weight:700;margin-bottom:2px">Tạo hồ sơ bệnh án</h3>
      <div style="font-size:.8rem;color:var(--muted)">Bệnh nhân: <?=e($selPat['ho_ten'])?></div>
    </div>
    <button onclick="document.getElementById('newRecordModal').style.display='none'" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--muted)">×</button>
  </div>
  <form method="POST">
    <input type="hidden" name="action" value="create">
    <div class="form-grid-2">
      <div class="app-fg"><label>Ngày khám</label><input type="date" name="ngay_kham" value="<?=date('Y-m-d')?>"></div>
      <div class="app-fg"><label>Lịch hẹn liên kết</label>
        <select name="lichhen_id">
          <option value="">-- Không liên kết --</option>
          <?php foreach($completedAppts as $la):?>
          <option value="<?=$la['id']?>"><?=date('d/m/Y',strtotime($la['ngay_hen']))?> — <?=substr($la['gio_hen'],0,5)?></option>
          <?php endforeach;?>
        </select>
      </div>
      <div class="app-fg" style="grid-column:1/-1"><label>Chẩn đoán *</label><input type="text" name="chan_doan" placeholder="Nhập chẩn đoán bệnh..." required></div>
      <div class="app-fg" style="grid-column:1/-1"><label>Triệu chứng</label><textarea name="trieu_chung" rows="2" placeholder="Mô tả triệu chứng..."></textarea></div>
      <div class="app-fg"><label>Kết quả khám</label><input type="text" name="ket_qua" placeholder="VD: Huyết áp 120/80"></div>
      <div class="app-fg"><label>Ghi chú</label><input type="text" name="ghi_chu" placeholder="Ghi chú thêm..."></div>
    </div>
    <div style="display:flex;gap:10px;margin-top:16px">
      <button type="submit" class="btn-submit" style="flex:1">💾 Lưu hồ sơ</button>
      <button type="button" onclick="document.getElementById('newRecordModal').style.display='none'" style="flex:1;padding:13px;border:1.5px solid var(--line);border-radius:11px;background:#fff;font-size:.95rem;font-weight:600;cursor:pointer">Hủy</button>
    </div>
  </form>
</div></div>
<?php endif;?>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
