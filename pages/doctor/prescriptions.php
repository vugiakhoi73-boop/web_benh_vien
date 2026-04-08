<?php
define('ROOT_PATH', dirname(__DIR__,2)); define('ROOT_URL','');
require_once ROOT_PATH.'/config/bootstrap.php';
$user=auth('doctor'); $pageTitle='Đơn thuốc'; $activePage='prescriptions';
$did=$user['id'];

// AJAX: load hồ sơ bệnh án theo bệnh nhân
if(isset($_GET['get_hsb'])&&isset($_GET['pid'])){
    header('Content-Type: application/json');
    $rows=db()->all("SELECT id,chan_doan,ngay_kham FROM hosobenhan WHERE patient_id=? AND doctor_id=? ORDER BY ngay_kham DESC LIMIT 20",[intval($_GET['pid']),$did])??[];
    echo json_encode($rows); exit;
}

// Xử lý tạo đơn thuốc
if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=trim($_POST['action']??'');
    if($action==='create'){
        $hsbId=intval($_POST['hosobenhan_id']??0)?:null;
        $pid=intval($_POST['patient_id']??0);
        $loiDan=trim($_POST['loi_dan']??'');
        $thuocIds=$_POST['thuoc_id']??[];
        $soLuongs=$_POST['so_luong']??[];
        $cachDungs=$_POST['cach_dung']??[];

        $validThuoc=array_filter($thuocIds,fn($t)=>intval($t)>0);
        if($pid&&count($validThuoc)>0){
            // Nếu không có hồ sơ, bắt buộc có pid
            $dtId=db()->insert("INSERT INTO donthuoc (hosobenhan_id,patient_id,doctor_id,loi_dan) VALUES (?,?,?,?)",
                [$hsbId,$pid,$did,$loiDan]);
            foreach($thuocIds as $i=>$tid){
                $tid=intval($tid);
                if($tid<=0)continue;
                $sl=max(1,intval($soLuongs[$i]??1));
                $cd=trim($cachDungs[$i]??'');
                db()->exec("INSERT INTO chitiet_donthuoc (donthuoc_id,thuoc_id,so_luong,cach_dung) VALUES (?,?,?,?)",[$dtId,$tid,$sl,$cd]);
                // Trừ tồn kho
                db()->exec("UPDATE thuoc SET ton_kho=GREATEST(0,ton_kho-?) WHERE id=?",[$sl,$tid]);
            }
            flash('success','Tạo đơn thuốc thành công!');
        } else {
            flash('error','Vui lòng chọn bệnh nhân và ít nhất 1 loại thuốc.');
        }
        redirect('/pages/doctor/prescriptions.php');
    }
}

$filter=$_GET['status']??'all';
$sql="SELECT dt.*,p.ho_ten AS pname,COUNT(ct.id) AS so_thuoc
      FROM donthuoc dt
      JOIN nguoidung p ON p.id=dt.patient_id
      LEFT JOIN chitiet_donthuoc ct ON ct.donthuoc_id=dt.id
      WHERE dt.doctor_id=?";
$params=[$did];
if($filter!=='all'){$sql.=" AND dt.trang_thai=?";$params[]=$filter;}
$sql.=" GROUP BY dt.id ORDER BY dt.ngay_ke DESC";
$prescriptions=db()->all($sql,$params)??[];

// Bệnh nhân đã từng khám với bác sĩ này
$patients=db()->all("SELECT DISTINCT p.id,p.ho_ten FROM nguoidung p JOIN lichhen l ON l.patient_id=p.id WHERE l.doctor_id=? ORDER BY p.ho_ten",[$did])??[];
$meds=db()->all("SELECT * FROM thuoc WHERE trang_thai!='empty' ORDER BY ten_thuoc")??[];

$flashOk=getFlash('success'); $flashErr=getFlash('error');
require ROOT_PATH.'/includes/layout.php';
?>
<?php if($flashOk)echo "<div class='flash-success'>✅ {$flashOk}</div>";if($flashErr)echo "<div class='flash-error'>⚠️ {$flashErr}</div>";?>

<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;align-items:center">
  <?php foreach(['all'=>'Tất cả','pending'=>'Chờ cấp phát','dispensed'=>'Đã cấp'] as $v=>$l):$a=$filter===$v;?>
  <a href="?status=<?=$v?>" style="padding:8px 16px;border-radius:9px;font-size:.83rem;font-weight:600;text-decoration:none;background:<?=$a?'var(--p)':'#fff'?>;color:<?=$a?'#fff':'var(--muted)'?>;border:1.5px solid <?=$a?'var(--p)':'var(--line)'?>"><?=$l?></a>
  <?php endforeach;?>
  <button onclick="document.getElementById('newModal').style.display='flex'" style="margin-left:auto;padding:9px 18px;border-radius:9px;font-size:.83rem;font-weight:700;background:linear-gradient(135deg,var(--p),var(--p-dk));color:#fff;border:none;cursor:pointer">+ Tạo đơn thuốc</button>
</div>

<div class="data-table-wrap">
  <div class="data-table-head"><h3>Danh sách đơn thuốc (<?=count($prescriptions)?>)</h3></div>
  <table>
    <thead><tr><th>Mã</th><th>Bệnh nhân</th><th>Số thuốc</th><th>Lời dặn</th><th>Ngày kê</th><th>Trạng thái</th><th>Chi tiết</th></tr></thead>
    <tbody>
    <?php if(empty($prescriptions)):?>
    <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--muted)">Chưa có đơn thuốc nào</td></tr>
    <?php else: foreach($prescriptions as $dt):
      $sb=$dt['trang_thai']==='dispensed'?'badge-green':'badge-amber';
      $sl=$dt['trang_thai']==='dispensed'?'Đã cấp phát':'Chờ cấp phát';
    ?>
    <tr>
      <td style="font-weight:700;color:var(--p-dk)">DT-<?=str_pad($dt['id'],4,'0',STR_PAD_LEFT)?></td>
      <td><?=e($dt['pname'])?></td>
      <td><span class="badge badge-blue"><?=$dt['so_thuoc']?> loại</span></td>
      <td style="color:var(--muted);font-size:.82rem"><?=e(mb_strimwidth($dt['loi_dan']??'—',0,40,'...','UTF-8'))?></td>
      <td style="font-size:.82rem;color:var(--muted)"><?=date('d/m/Y H:i',strtotime($dt['ngay_ke']))?></td>
      <td><span class="badge <?=$sb?>"><?=$sl?></span></td>
      <td><a href="?detail=<?=$dt['id']?>" class="btn-sm btn-sm-gray">Xem</a></td>
    </tr>
    <?php endforeach;endif;?>
    </tbody>
  </table>
</div>

<!-- Chi tiết đơn thuốc -->
<?php if(isset($_GET['detail'])):
  $dt=db()->one("SELECT dt.*,p.ho_ten AS pname FROM donthuoc dt JOIN nguoidung p ON p.id=dt.patient_id WHERE dt.id=? AND dt.doctor_id=? LIMIT 1",[intval($_GET['detail']),$did]);
  if($dt):
    $items=db()->all("SELECT ct.*,t.ten_thuoc,t.don_vi,t.gia_ban FROM chitiet_donthuoc ct JOIN thuoc t ON t.id=ct.thuoc_id WHERE ct.donthuoc_id=?",[$dt['id']])??[];
    $tongTien=array_sum(array_map(fn($i)=>$i['gia_ban']*$i['so_luong'],$items));
?>
<div style="position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;display:flex;align-items:center;justify-content:center">
<div style="background:#fff;border-radius:20px;padding:28px;width:100%;max-width:540px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.3)">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:20px">
    <div>
      <div style="font-weight:800;font-size:1.05rem;color:var(--p-dk)">Đơn thuốc DT-<?=str_pad($dt['id'],4,'0',STR_PAD_LEFT)?></div>
      <div style="font-size:.82rem;color:var(--muted);margin-top:3px">BN: <?=e($dt['pname'])?> · <?=date('d/m/Y H:i',strtotime($dt['ngay_ke']))?></div>
    </div>
    <a href="?" style="font-size:1.4rem;color:var(--muted);text-decoration:none;line-height:1">×</a>
  </div>
  <?php if($dt['loi_dan']):?>
  <div style="background:#fef3c7;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:.84rem;border-left:3px solid #f59e0b">
    <strong>💬 Lời dặn:</strong> <?=e($dt['loi_dan'])?>
  </div>
  <?php endif;?>
  <?php foreach($items as $item):?>
  <div style="border:1px solid var(--line);border-radius:12px;padding:14px 16px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center">
    <div>
      <div style="font-weight:700;font-size:.92rem">💊 <?=e($item['ten_thuoc'])?></div>
      <div style="font-size:.78rem;color:var(--muted);margin-top:3px">Cách dùng: <?=e($item['cach_dung']??'Theo chỉ định')?></div>
    </div>
    <div style="text-align:right;flex-shrink:0">
      <div style="font-weight:700;font-size:.9rem"><?=$item['so_luong']?> <?=e($item['don_vi']??'')?></div>
      <div style="font-size:.75rem;color:#059669"><?=number_format($item['gia_ban']*$item['so_luong'],0,',','.')?>đ</div>
    </div>
  </div>
  <?php endforeach;?>
  <div style="background:var(--frost);border-radius:10px;padding:12px 16px;display:flex;justify-content:space-between;align-items:center;margin-top:4px">
    <span style="font-weight:600;color:var(--muted)">Tổng tiền thuốc</span>
    <span style="font-weight:800;font-size:1rem;color:#059669"><?=number_format($tongTien,0,',','.')?>đ</span>
  </div>
  <a href="?" style="display:block;margin-top:16px;text-align:center;padding:12px;border:1.5px solid var(--line);border-radius:11px;color:var(--ink);font-weight:600;text-decoration:none">Đóng</a>
</div></div>
<?php endif;endif;?>

<!-- New Modal -->
<div id="newModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center">
<div style="background:#fff;border-radius:20px;padding:28px;width:100%;max-width:600px;max-height:92vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.3)">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h3 style="font-size:1rem;font-weight:700">+ Tạo đơn thuốc mới</h3>
    <button onclick="document.getElementById('newModal').style.display='none'" style="background:none;border:none;font-size:1.4rem;cursor:pointer;color:var(--muted)">×</button>
  </div>
  <?php if(empty($patients)):?>
  <div style="text-align:center;padding:30px;color:var(--muted)">
    <div style="font-size:2rem;margin-bottom:10px">👤</div>
    <p>Chưa có bệnh nhân nào. Hãy hoàn thành lịch hẹn trước.</p>
  </div>
  <?php else:?>
  <form method="POST">
    <input type="hidden" name="action" value="create">
    <div class="form-grid-2">
      <div class="app-fg"><label>Bệnh nhân *</label>
        <select name="patient_id" id="patientSel" required onchange="loadHsb(this.value)">
          <option value="">-- Chọn bệnh nhân --</option>
          <?php foreach($patients as $p):?><option value="<?=$p['id']?>"><?=e($p['ho_ten'])?></option><?php endforeach;?>
        </select>
      </div>
      <div class="app-fg"><label>Hồ sơ bệnh án</label>
        <select name="hosobenhan_id" id="hsbSelect">
          <option value="">-- Chọn bệnh nhân trước --</option>
        </select>
      </div>
    </div>
    <div class="app-fg"><label>Lời dặn</label>
      <textarea name="loi_dan" rows="2" placeholder="VD: Uống sau ăn, không dùng rượu bia..."></textarea>
    </div>
    <div style="font-weight:700;font-size:.85rem;margin-bottom:10px;color:var(--ink)">💊 Danh sách thuốc</div>
    <div id="medRows">
      <div class="med-row" style="display:grid;grid-template-columns:2.5fr 0.8fr 2fr auto;gap:8px;margin-bottom:8px;align-items:center">
        <select name="thuoc_id[]" style="font-size:.82rem">
          <option value="">-- Chọn thuốc --</option>
          <?php foreach($meds as $m):?><option value="<?=$m['id']?>"><?=e($m['ten_thuoc'])?> (<?=e($m['don_vi']??'')?>) — còn <?=$m['ton_kho']?></option><?php endforeach;?>
        </select>
        <input type="number" name="so_luong[]" value="1" min="1" placeholder="SL" style="font-size:.82rem">
        <input type="text" name="cach_dung[]" placeholder="Cách dùng" style="font-size:.82rem">
        <button type="button" onclick="removeMed(this)" style="background:#fee2e2;color:#dc2626;border:none;border-radius:8px;padding:8px 10px;cursor:pointer;font-weight:700">×</button>
      </div>
    </div>
    <button type="button" onclick="addMed()" style="width:100%;padding:9px;border:1.5px dashed var(--line);border-radius:9px;background:var(--frost);color:var(--muted);cursor:pointer;font-size:.83rem;margin-bottom:16px">+ Thêm thuốc</button>
    <div style="display:flex;gap:10px">
      <button type="submit" class="btn-submit" style="flex:1">💾 Tạo đơn thuốc</button>
      <button type="button" onclick="document.getElementById('newModal').style.display='none'" style="flex:1;padding:13px;border:1.5px solid var(--line);border-radius:11px;background:#fff;font-size:.9rem;font-weight:600;cursor:pointer">Hủy</button>
    </div>
  </form>
  <?php endif;?>
</div></div>

<script>
const medOpts=`<?php foreach($meds as $m):?><option value="<?=$m['id']?>"><?=addslashes(e($m['ten_thuoc']))?> (<?=addslashes(e($m['don_vi']??''))?>) — còn <?=$m['ton_kho']?></option><?php endforeach;?>`;
function addMed(){
  const row=document.createElement('div');
  row.className='med-row';
  row.style.cssText='display:grid;grid-template-columns:2.5fr 0.8fr 2fr auto;gap:8px;margin-bottom:8px;align-items:center';
  row.innerHTML=`<select name="thuoc_id[]" style="font-size:.82rem"><option value="">-- Chọn thuốc --</option>${medOpts}</select><input type="number" name="so_luong[]" value="1" min="1" style="font-size:.82rem"><input type="text" name="cach_dung[]" placeholder="Cách dùng" style="font-size:.82rem"><button type="button" onclick="removeMed(this)" style="background:#fee2e2;color:#dc2626;border:none;border-radius:8px;padding:8px 10px;cursor:pointer;font-weight:700">×</button>`;
  document.getElementById('medRows').appendChild(row);
}
function removeMed(btn){const rows=document.querySelectorAll('.med-row');if(rows.length>1)btn.closest('.med-row').remove();}
function loadHsb(pid){
  const sel=document.getElementById('hsbSelect');
  sel.innerHTML='<option value="">Đang tải...</option>';
  if(!pid){sel.innerHTML='<option value="">-- Chọn bệnh nhân trước --</option>';return;}
  fetch(`?get_hsb=1&pid=${pid}`)
    .then(r=>r.json())
    .then(data=>{
      sel.innerHTML='<option value="">-- Không liên kết hồ sơ --</option>';
      data.forEach(h=>{
        const o=document.createElement('option');
        o.value=h.id;
        o.textContent=h.ngay_kham+' — '+(h.chan_doan||'Chưa có chẩn đoán');
        sel.appendChild(o);
      });
      if(!data.length)sel.innerHTML='<option value="">Chưa có hồ sơ bệnh án</option>';
    })
    .catch(()=>{sel.innerHTML='<option value="">Lỗi tải dữ liệu</option>';});
}
</script>
<?php require ROOT_PATH.'/includes/layout_end.php'; ?>
