<?php
define('ROOT_PATH', dirname(__DIR__,2));
define('ROOT_URL',  '');
require_once ROOT_PATH.'/config/bootstrap.php';
$user = auth('patient');
$pageTitle = 'Đặt lịch khám'; $activePage = 'appointment';
$pid = $user['id']; $err = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $did  = intval($_POST['doctor_id']??0);
    $ckid = intval($_POST['chuyenkhoa_id']??0)?:null;
    $ngay = trim($_POST['ngay_hen']??'');
    $gio  = trim($_POST['gio_hen']??'');
    $lydo = trim($_POST['ly_do']??'');
    if (!$did||!$ngay||!$gio) { $err='Vui lòng chọn đầy đủ bác sĩ, ngày và giờ khám.'; }
    elseif (strtotime($ngay)<strtotime('today')) { $err='Ngày hẹn không được là ngày trong quá khứ.'; }
    else {
        $trung=db()->one("SELECT id FROM lichhen WHERE doctor_id=? AND ngay_hen=? AND gio_hen=? AND trang_thai NOT IN ('cancelled') LIMIT 1",[$did,$ngay,$gio.':00']);
        if ($trung) { $err='Giờ này bác sĩ đã có lịch. Vui lòng chọn giờ khác.'; }
        else {
            $newId=db()->insert("INSERT INTO lichhen (patient_id,doctor_id,chuyenkhoa_id,ngay_hen,gio_hen,ly_do,trang_thai) VALUES (?,?,?,?,?,?,'waiting')",[$pid,$did,$ckid,$ngay,$gio,$lydo]);
            if ($newId) { flash('success','Đặt lịch thành công! Mã: LH-'.str_pad($newId,4,'0',STR_PAD_LEFT)); redirect('/pages/patient/history.php'); }
            else $err='Có lỗi xảy ra. Vui lòng thử lại.';
        }
    }
}

$chuyenKhoa = db()->all("SELECT * FROM chuyenkhoa ORDER BY ten");
$bacSi = db()->all("SELECT id,ho_ten,chuyen_khoa FROM nguoidung WHERE vai_tro='doctor' AND trang_thai='active' ORDER BY ho_ten");

// Giữ lại lựa chọn - ưu tiên POST > GET > default
$selDoc  = intval($_POST['doctor_id'] ?? $_GET['doctor_id'] ?? 0);
$selCk   = intval($_POST['chuyenkhoa_id'] ?? $_GET['chuyenkhoa_id'] ?? 0);
$selDate = $_POST['ngay_hen'] ?? $_GET['date'] ?? date('Y-m-d', strtotime('+1 day'));
$selGio  = $_POST['gio_hen'] ?? '';

// Load slots đã đặt - dùng AJAX để không bị reload page
$booked = [];
if ($selDoc && $selDate) {
    $rows = db()->all("SELECT gio_hen FROM lichhen WHERE doctor_id=? AND ngay_hen=? AND trang_thai!='cancelled'",[$selDoc,$selDate]);
    $booked = array_map(fn($r)=>substr($r['gio_hen'],0,5), $rows);
}
$allSlots=['08:00','08:30','09:00','09:30','10:00','10:30','13:30','14:00','14:30','15:00','15:30','16:00'];

require ROOT_PATH.'/includes/layout.php';
?>
<?php if($err): ?><div class="flash-error">⚠️ <?=e($err)?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
<div style="display:flex;flex-direction:column;gap:20px">

<!-- Step 1 Chuyên khoa -->
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:20px">
  <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid #f1f5f9">
    <div style="width:32px;height:32px;background:var(--p-lt);border-radius:9px;display:flex;align-items:center;justify-content:center">🏥</div>
    <strong>Bước 1 — Chọn chuyên khoa</strong>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
  <?php $icons=['❤️','👶','🔬','🩺','👁️','👂','🦴','🧠'];
  foreach($chuyenKhoa as $i=>$ck): $sel=($selCk==$ck['id']); ?>
  <label style="cursor:pointer" onclick="filterDocs(<?=$ck['id']?>,'<?=addslashes(e($ck['ten']))?>')">
    <input type="radio" name="chuyenkhoa_id" value="<?=$ck['id']?>" form="apptForm" <?=$sel?'checked':''?> style="display:none">
    <div class="ck-card" data-id="<?=$ck['id']?>" style="padding:12px;border-radius:11px;border:2px solid <?=$sel?'var(--p)':'var(--line)'?>;background:<?=$sel?'var(--p-lt)':'var(--frost)'?>;text-align:center;cursor:pointer;transition:all .15s">
      <div style="font-size:1.4rem;margin-bottom:4px"><?=$icons[$i]??'🏥'?></div>
      <div style="font-size:.75rem;font-weight:700;color:<?=$sel?'var(--p-dk)':'var(--ink)'?>"><?=e($ck['ten'])?></div>
    </div>
  </label>
  <?php endforeach; ?>
  </div>
</div>

<!-- Step 2 Bác sĩ -->
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:20px">
  <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid #f1f5f9">
    <div style="width:32px;height:32px;background:var(--em-lt);border-radius:9px;display:flex;align-items:center;justify-content:center">👨‍⚕️</div>
    <strong>Bước 2 — Chọn bác sĩ</strong>
  </div>
  <div id="docList" style="display:flex;flex-direction:column;gap:8px">
  <?php foreach($bacSi as $bs): $sel=($selDoc==$bs['id']); ?>
  <label style="cursor:pointer">
    <input type="radio" name="doctor_id" value="<?=$bs['id']?>" data-ck="<?=e($bs['chuyen_khoa']??'')?>" form="apptForm" <?=$sel?'checked':''?> onchange="onDocChange(<?=$bs['id']?>)" style="display:none">
    <div class="di" data-ck="<?=e($bs['chuyen_khoa']??'')?>" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;border:2px solid <?=$sel?'var(--p)':'var(--line)'?>;background:<?=$sel?'var(--p-lt)':'#fafafa'?>;transition:all .15s">
      <div style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,var(--p),var(--emerald));display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:800;color:#fff;flex-shrink:0">
        <?=mb_strtoupper(mb_substr(preg_replace('/^(BS\.?\s*)/i','',$bs['ho_ten']),0,2,'UTF-8'),'UTF-8')?>
      </div>
      <div>
        <div class="dn" style="font-size:.88rem;font-weight:700;color:<?=$sel?'var(--p-dk)':'var(--ink)'?>">BS. <?=e($bs['ho_ten'])?></div>
        <div style="font-size:.75rem;color:var(--muted)"><?=e($bs['chuyen_khoa']??'Đa khoa')?></div>
      </div>
    </div>
  </label>
  <?php endforeach; ?>
  </div>
</div>

<!-- Step 3 Ngày -->
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:20px">
  <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid #f1f5f9">
    <div style="width:32px;height:32px;background:var(--am-lt);border-radius:9px;display:flex;align-items:center;justify-content:center">📅</div>
    <strong>Bước 3 — Chọn ngày khám</strong>
  </div>
  <input type="date" id="ngayHen" name="ngay_hen" form="apptForm" value="<?=e($selDate)?>" min="<?=date('Y-m-d',strtotime('+1 day'))?>"
    onchange="loadSlots()"
    style="width:100%;padding:11px 14px;border:1.5px solid var(--line);border-radius:10px;font-size:.9rem;outline:none;font-family:inherit">
</div>

</div><!-- end left col -->

<!-- RIGHT COL -->
<div style="display:flex;flex-direction:column;gap:20px">

<!-- Step 4 Giờ -->
<div style="background:#fff;border-radius:16px;border:1px solid var(--line);padding:20px">
  <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid #f1f5f9">
    <div style="width:32px;height:32px;background:var(--vi-lt);border-radius:9px;display:flex;align-items:center;justify-content:center">⏰</div>
    <strong>Bước 4 — Chọn giờ khám</strong>
  </div>
  <div id="slotGrid" style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px">
  <?php foreach($allSlots as $s):
    $taken=in_array($s,$booked); $isSel=($selGio===$s); ?>
  <label style="cursor:<?=$taken?'not-allowed':'pointer'?>">
    <input type="radio" name="gio_hen" value="<?=$s?>" form="apptForm" <?=$isSel?'checked':''?> <?=$taken?'disabled':''?> onchange="onSlotChange(this)" style="display:none">
    <div class="sc" style="padding:9px 4px;border-radius:9px;text-align:center;font-size:.82rem;font-weight:700;border:1.5px solid <?=$taken?'#f1f5f9':($isSel?'var(--p)':'var(--line)')?>;background:<?=$taken?'#f8fafc':($isSel?'var(--p)':'#fff')?>;color:<?=$taken?'#cbd5e1':($isSel?'#fff':'var(--ink)')?>;transition:all .15s">
      <?=$s?><?php if($taken): ?><div style="font-size:.6rem;margin-top:2px;opacity:.6">Đã đặt</div><?php endif; ?>
    </div>
  </label>
  <?php endforeach; ?>
  </div>
  <div style="display:flex;gap:14px;margin-top:12px;font-size:.72rem;color:var(--muted)">
    <span>🟦 Đã chọn</span><span>⬜ Còn trống</span><span>⬛ Đã đặt</span>
  </div>
  <div id="slotLoading" style="display:none;text-align:center;padding:20px;color:var(--muted);font-size:.85rem">⏳ Đang tải lịch...</div>
</div>

<!-- Step 5 Xác nhận -->
<div style="background:#fff;border-radius:16px;border:2px solid var(--p);padding:20px">
  <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid var(--p-lt)">
    <div style="width:32px;height:32px;background:var(--p-lt);border-radius:9px;display:flex;align-items:center;justify-content:center">✅</div>
    <strong>Bước 5 — Xác nhận đặt lịch</strong>
  </div>
  <div class="app-fg" style="margin-bottom:16px">
    <label>Lý do khám <span style="font-weight:400;color:var(--muted)">(không bắt buộc)</span></label>
    <textarea name="ly_do" form="apptForm" rows="2" placeholder="Mô tả triệu chứng..."><?=e($_POST['ly_do']??'')?></textarea>
  </div>
  <div style="background:var(--frost);border-radius:11px;padding:14px;margin-bottom:16px;font-size:.83rem">
    <div style="display:flex;justify-content:space-between;margin-bottom:7px"><span style="color:var(--muted)">Bác sĩ</span><span id="sum_doc" style="font-weight:700">— Chưa chọn —</span></div>
    <div style="display:flex;justify-content:space-between;margin-bottom:7px"><span style="color:var(--muted)">Ngày</span><span id="sum_date" style="font-weight:700"><?php $dp=explode('-',$selDate);echo $dp[2].'/'.$dp[1].'/'.$dp[0];?></span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Giờ</span><span id="sum_time" style="font-weight:700">— Chưa chọn —</span></div>
  </div>
  <form id="apptForm" method="POST">
    <button type="submit" class="btn-submit">📅 Xác nhận đặt lịch</button>
  </form>
</div>

</div><!-- end right col -->
</div><!-- end grid -->

<script>
let currentDoc=<?=$selDoc?>;
let currentDate='<?=e($selDate)?>';
const allSlots=['08:00','08:30','09:00','09:30','10:00','10:30','13:30','14:00','14:30','15:00','15:30','16:00'];
<?php if($selDoc):?>
document.getElementById('sum_doc').textContent='BS. <?=addslashes(e(collect_docname($selDoc,$bacSi)))?>';
<?php endif;?>
<?php if($selGio):?>
document.getElementById('sum_time').textContent='<?=e($selGio)?>';
<?php endif;?>

<?php
function collect_docname($id,$list){foreach($list as $b){if($b['id']==$id)return $b['ho_ten'];}return '';}
?>

function onDocChange(did){
  currentDoc=did;
  // Update visual
  document.querySelectorAll('.di').forEach(d=>{
    const isSel=d.closest('label').querySelector('input').value==did;
    d.style.borderColor=isSel?'var(--p)':'var(--line)';
    d.style.background=isSel?'var(--p-lt)':'#fafafa';
    d.querySelector('.dn').style.color=isSel?'var(--p-dk)':'var(--ink)';
  });
  const dn=document.querySelector(`[name=doctor_id][value="${did}"]`).closest('label').querySelector('.dn');
  document.getElementById('sum_doc').textContent=dn?dn.textContent.trim():'—';
  loadSlots();
}

function onSlotChange(input){
  document.querySelectorAll('[name=gio_hen]').forEach(r=>{
    if(!r.disabled){const b=r.closest('label').querySelector('.sc');b.style.background='#fff';b.style.color='var(--ink)';b.style.borderColor='var(--line)';}
  });
  const b=input.closest('label').querySelector('.sc');
  b.style.background='var(--p)';b.style.color='#fff';b.style.borderColor='var(--p)';
  document.getElementById('sum_time').textContent=input.value;
}

function loadSlots(){
  const dateInput=document.getElementById('ngayHen');
  currentDate=dateInput.value;
  if(!currentDoc||!currentDate){return;}
  const dp=currentDate.split('-');
  document.getElementById('sum_date').textContent=dp[2]+'/'+dp[1]+'/'+dp[0];
  // Show loading
  document.getElementById('slotLoading').style.display='block';
  document.getElementById('slotGrid').style.opacity='.3';
  fetch(`?get_slots=1&did=${currentDoc}&date=${currentDate}`)
    .then(r=>r.json())
    .then(booked=>{
      const grid=document.getElementById('slotGrid');
      grid.innerHTML='';
      allSlots.forEach(s=>{
        const taken=booked.includes(s);
        const label=document.createElement('label');
        label.style.cursor=taken?'not-allowed':'pointer';
        label.innerHTML=`<input type="radio" name="gio_hen" value="${s}" form="apptForm" ${taken?'disabled':''} onchange="onSlotChange(this)" style="display:none"><div class="sc" style="padding:9px 4px;border-radius:9px;text-align:center;font-size:.82rem;font-weight:700;border:1.5px solid ${taken?'#f1f5f9':'var(--line)'};background:${taken?'#f8fafc':'#fff'};color:${taken?'#cbd5e1':'var(--ink)'};transition:all .15s">${s}${taken?'<div style="font-size:.6rem;margin-top:2px;opacity:.6">Đã đặt</div>':''}</div>`;
        grid.appendChild(label);
      });
      document.getElementById('slotLoading').style.display='none';
      document.getElementById('slotGrid').style.opacity='1';
      document.getElementById('sum_time').textContent='— Chưa chọn —';
    })
    .catch(()=>{document.getElementById('slotLoading').style.display='none';document.getElementById('slotGrid').style.opacity='1';});
}

function filterDocs(ckid, ckName){
  document.querySelectorAll('.ck-card').forEach(c=>{
    const isSel=c.dataset.id==ckid;
    c.style.borderColor=isSel?'var(--p)':'var(--line)';
    c.style.background=isSel?'var(--p-lt)':'var(--frost)';
  });
  document.querySelectorAll('#docList label').forEach(l=>{
    const ck=l.querySelector('[data-ck]')?.dataset.ck||'';
    l.style.display=(!ckid||ck===ckName)?'':'none';
  });
}

// Init
(function(){
  const d=document.querySelector('[name=doctor_id]:checked');
  if(d){const dn=d.closest('label').querySelector('.dn');if(dn)document.getElementById('sum_doc').textContent=dn.textContent.trim();}
  const t=document.querySelector('[name=gio_hen]:checked');
  if(t)document.getElementById('sum_time').textContent=t.value;
  <?php if($selCk):?>filterDocs(<?=$selCk?>,'<?=addslashes(e($chuyenKhoa[array_search($selCk,array_column($chuyenKhoa,'id'))]['ten']??''))?>');<?php endif;?>
})();
</script>
<?php
// AJAX endpoint lấy slots
if(isset($_GET['get_slots'])){
    header('Content-Type: application/json');
    $did2=intval($_GET['did']??0);
    $date=trim($_GET['date']??'');
    if($did2&&$date){
        $rows=db()->all("SELECT gio_hen FROM lichhen WHERE doctor_id=? AND ngay_hen=? AND trang_thai!='cancelled'",[$did2,$date])??[];
        $booked2=array_map(fn($r)=>substr($r['gio_hen'],0,5),$rows);
        echo json_encode($booked2);
    } else echo '[]';
    exit;
}
?>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
