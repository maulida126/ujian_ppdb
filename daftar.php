<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/koneksi.php';

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }

$values = ['nama_lengkap'=>'','nisn'=>'','tempat_lahir'=>'','tanggal_lahir'=>'','jenis_kelamin'=>'','alamat'=>'','asal_sekolah'=>'','no_hp'=>'','jurusan'=>''];
$errors = [];
$notice = null;
$noticeType = 'warning';
$success = $_SESSION['ppdb_success'] ?? null;
unset($_SESSION['ppdb_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $_) $values[$key] = trim((string)($_POST[$key] ?? ''));
    if ($values['nama_lengkap'] === '' || mb_strlen($values['nama_lengkap']) > 100) $errors['nama_lengkap'] = 'Nama wajib diisi (maksimal 100 karakter).';
    if (!preg_match('/^[0-9]{10}$/', $values['nisn'])) $errors['nisn'] = 'NISN harus tepat 10 digit angka.';
    if ($values['tempat_lahir'] === '' || mb_strlen($values['tempat_lahir']) > 50) $errors['tempat_lahir'] = 'Tempat lahir wajib diisi (maksimal 50 karakter).';
    $date = DateTime::createFromFormat('!Y-m-d', $values['tanggal_lahir']);
    if (!$date || $date->format('Y-m-d') !== $values['tanggal_lahir'] || $values['tanggal_lahir'] > date('Y-m-d')) $errors['tanggal_lahir'] = 'Masukkan tanggal lahir yang benar dan tidak di masa depan.';
    if (!in_array($values['jenis_kelamin'], ['Laki-laki','Perempuan'], true)) $errors['jenis_kelamin'] = 'Pilih jenis kelamin.';
    if ($values['alamat'] === '') $errors['alamat'] = 'Alamat wajib diisi.';
    if ($values['asal_sekolah'] === '' || mb_strlen($values['asal_sekolah']) > 100) $errors['asal_sekolah'] = 'Asal sekolah wajib diisi (maksimal 100 karakter).';
    if (!preg_match('/^[0-9]{8,15}$/', $values['no_hp'])) $errors['no_hp'] = 'Nomor HP harus berisi 8 sampai 15 digit angka.';
    $jurusanTersedia = ['DKV','RPL','TAB','TBKR','TKR','TKJ','TP','TPL','TSM'];
    if (!in_array($values['jurusan'], $jurusanTersedia, true)) $errors['jurusan'] = 'Pilih salah satu jurusan yang tersedia.';
    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO pendaftaran (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan) VALUES (:nama_lengkap, :nisn, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :asal_sekolah, :no_hp, :jurusan)');
            $stmt->execute($values);
            $_SESSION['ppdb_success'] = ['id'=>(int)$pdo->lastInsertId(),'nama_lengkap'=>$values['nama_lengkap'],'nisn'=>$values['nisn'],'jurusan'=>$values['jurusan']];
            header('Location: daftar.php#hasil'); exit;
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') $errors['nisn'] = 'NISN ini sudah terdaftar. Periksa kembali NISN kamu.';
            else { $notice = 'Pendaftaran belum dapat disimpan. Periksa koneksi dan struktur tabel database.'; $noticeType = 'danger'; }
        }
    }
    if ($errors && !$notice) $notice = 'Masih ada data yang perlu diperbaiki. Periksa pesan di bawah setiap kolom.';
}
$fields = [['nama_lengkap','Nama lengkap','text'],['nisn','NISN','text'],['tempat_lahir','Tempat lahir','text'],['tanggal_lahir','Tanggal lahir','date'],['asal_sekolah','Asal sekolah','text'],['no_hp','Nomor HP','tel']];
?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#102b4e">
<title>Formulir Pendaftaran · SMK PGRI 2 Ponorogo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--navy:#102b4e;--ink:#172b43}body{background:#f5f8fc;color:var(--ink);font-family:system-ui,-apple-system,"Segoe UI",sans-serif}.navbar{background:var(--navy)}.brand-mark{width:42px;height:42px;border-radius:13px;background:white;color:var(--navy);display:grid;place-items:center;font-weight:800}.hero{background:linear-gradient(120deg,#102b4e,#174d7c);color:white;padding:42px 0 72px}.eyebrow{font-size:.78rem;letter-spacing:.12em;text-transform:uppercase;font-weight:700;color:#91caff}.panel{border:0;border-radius:22px;box-shadow:0 16px 45px #16365b13}.section-wrap{margin-top:-38px;position:relative}.form-label{font-weight:650}.form-control,.form-select{padding:.72rem .85rem;border-color:#d8e2ee}.required{color:#dc3545}.footer{color:#6c7b8f}.result-icon{width:56px;height:56px;border-radius:50%;display:grid;place-items:center;background:#e1f5e8;color:#218443;font-size:1.6rem;margin:auto}
</style></head><body>
<nav class="navbar navbar-dark py-3"><div class="container"><a class="navbar-brand d-flex gap-2 align-items-center" href="index.php"><span class="brand-mark">P2</span><span class="fw-bold">SMK PGRI 2 <small class="d-block fw-normal opacity-75">PONOROGO</small></span></a><a class="btn btn-outline-light btn-sm rounded-pill px-3" href="index.php">Kembali ke beranda</a></div></nav>
<header class="hero"><div class="container"><div class="eyebrow mb-2">Penerimaan Peserta Didik Baru</div><h1 class="h2 fw-bold mb-2">Formulir pendaftaran</h1><p class="mb-0 text-white-50">Isi data dengan benar. Kolom bertanda <span class="text-warning">*</span> wajib diisi.</p></div></header>
<main class="container section-wrap pb-5"><section class="card panel p-4 p-lg-5">
<?php if ($notice): ?><div class="alert alert-<?= e($noticeType) ?>" role="alert"><?= e($notice) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success" id="hasil" role="status"><div class="text-center py-3"><div class="result-icon mb-3">✓</div><h2 class="h4 fw-bold">Pendaftaran berhasil!</h2><p class="text-secondary">Data pendaftaran telah tersimpan di database.</p></div><hr><div class="row g-3"><div class="col-md-6"><span class="text-secondary small">Nama lengkap</span><div class="fw-bold"><?= e($success['nama_lengkap']) ?></div></div><div class="col-md-3"><span class="text-secondary small">NISN</span><div class="fw-bold"><?= e($success['nisn']) ?></div></div><div class="col-md-3"><span class="text-secondary small">Jurusan</span><div class="fw-bold"><?= e($success['jurusan']) ?></div></div></div><div class="small mt-3">Nomor pendaftaran: <strong>PPDB-<?= str_pad((string)$success['id'],5,'0',STR_PAD_LEFT) ?></strong></div><div class="text-center mt-3"><a href="index.php" class="btn btn-outline-primary rounded-pill">Kembali ke beranda</a></div></div>
<?php else: ?>
<form method="post" id="ppdbForm" novalidate><div class="row g-3">
<?php foreach ($fields as [$name,$label,$type]): ?><div class="col-md-6"><label class="form-label" for="<?= e($name) ?>"><?= e($label) ?> <span class="required">*</span></label><input class="form-control <?= isset($errors[$name])?'is-invalid':'' ?>" id="<?= e($name) ?>" name="<?= e($name) ?>" type="<?= e($type) ?>" value="<?= e($values[$name]) ?>" <?= $name==='nisn'?'inputmode="numeric" maxlength="10" pattern="[0-9]{10}"':'' ?> <?= $name==='no_hp'?'inputmode="numeric" maxlength="15"':'' ?> <?= $name==='nama_lengkap'?'maxlength="100" autocomplete="name"':'' ?> <?= $name==='tempat_lahir'?'maxlength="50"':'' ?> <?= $name==='asal_sekolah'?'maxlength="100"':'' ?> required><?php if($name==='nama_lengkap'): ?><div class="form-text" id="nameHint">Nama akan muncul di konfirmasi.</div><?php elseif($name==='nisn'): ?><div class="form-text">Masukkan tepat 10 digit angka.</div><?php endif; ?><?php if(isset($errors[$name])): ?><div class="invalid-feedback"><?= e($errors[$name]) ?></div><?php endif; ?></div><?php endforeach; ?>
<div class="col-md-6"><label class="form-label d-block">Jenis kelamin <span class="required">*</span></label><div class="d-flex gap-4 pt-2"><div class="form-check"><input class="form-check-input" type="radio" name="jenis_kelamin" id="lk" value="Laki-laki" <?= $values['jenis_kelamin']==='Laki-laki'?'checked':'' ?> required><label class="form-check-label" for="lk">Laki-laki</label></div><div class="form-check"><input class="form-check-input" type="radio" name="jenis_kelamin" id="pr" value="Perempuan" <?= $values['jenis_kelamin']==='Perempuan'?'checked':'' ?>><label class="form-check-label" for="pr">Perempuan</label></div></div><?php if(isset($errors['jenis_kelamin'])): ?><div class="text-danger small mt-2"><?= e($errors['jenis_kelamin']) ?></div><?php endif; ?></div>
<div class="col-12"><label class="form-label" for="alamat">Alamat lengkap <span class="required">*</span></label><textarea class="form-control <?= isset($errors['alamat'])?'is-invalid':'' ?>" id="alamat" name="alamat" rows="3" required><?= e($values['alamat']) ?></textarea><?php if(isset($errors['alamat'])): ?><div class="invalid-feedback"><?= e($errors['alamat']) ?></div><?php endif; ?></div>
<div class="col-md-6"><label class="form-label" for="jurusan">Pilihan jurusan <span class="required">*</span></label><select class="form-select <?= isset($errors['jurusan'])?'is-invalid':'' ?>" id="jurusan" name="jurusan" required><option value="">Pilih jurusan</option><?php foreach (['DKV'=>'Desain Komunikasi Visual','RPL'=>'Rekayasa Perangkat Lunak','TAB'=>'Teknik Alat Berat','TBKR'=>'Teknik Bodi Kendaraan Ringan','TKR'=>'Teknik Kendaraan Ringan','TKJ'=>'Teknik Komputer dan Jaringan','TP'=>'Teknik Pemesinan','TPL'=>'Teknik Pengelasan','TSM'=>'Teknik Sepeda Motor'] as $kode=>$nama): ?><option value="<?= e($kode) ?>" <?= $values['jurusan']===$kode?'selected':'' ?>><?= e($kode) ?> — <?= e($nama) ?></option><?php endforeach; ?></select><div class="form-text" id="majorHint">Pilih salah satu dari 9 jurusan yang tersedia.</div><?php if(isset($errors['jurusan'])): ?><div class="invalid-feedback"><?= e($errors['jurusan']) ?></div><?php endif; ?></div>
</div><div class="d-flex flex-wrap align-items-center gap-3 mt-4"><button class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" type="button" id="reviewBtn">Periksa &amp; lanjutkan</button><span class="small text-secondary">Data diperiksa sebelum disimpan.</span></div></form>
<?php endif; ?></section></main><footer class="container text-center footer py-4 small">PPDB SMK PGRI 2 Ponorogo · Pendaftaran Peserta Didik Baru</footer>
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4"><div class="modal-header border-0 pb-0"><div><div class="eyebrow text-primary">Konfirmasi</div><h2 class="modal-title h4 fw-bold" id="confirmTitle">Periksa data pendaftaran</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body"><p class="text-secondary">Pastikan informasi berikut sudah benar sebelum dikirim.</p><dl class="row mb-0" id="summary"></dl></div><div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Kembali perbaiki</button><button type="button" class="btn btn-primary rounded-pill px-4" id="submitBtn">Ya, kirim pendaftaran</button></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script>
(() => { const form=document.getElementById('ppdbForm'); if(!form)return; const modal=new bootstrap.Modal(document.getElementById('confirmModal')); const labels={nama_lengkap:'Nama lengkap',nisn:'NISN',tempat_lahir:'Tempat lahir',tanggal_lahir:'Tanggal lahir',jenis_kelamin:'Jenis kelamin',alamat:'Alamat',asal_sekolah:'Asal sekolah',no_hp:'Nomor HP',jurusan:'Pilihan jurusan'}; const get=n=>n==='jenis_kelamin'?form.querySelector('[name="jenis_kelamin"]:checked')?.value||'':form.elements[n].value.trim();
const review=()=>{if(!form.reportValidity())return;const nisn=get('nisn'),phone=get('no_hp');if(!/^\d{10}$/.test(nisn)){document.getElementById('nisn').setCustomValidity('NISN harus tepat 10 digit angka.');document.getElementById('nisn').reportValidity();document.getElementById('nisn').setCustomValidity('');return}if(!/^\d{8,15}$/.test(phone)){document.getElementById('no_hp').setCustomValidity('Nomor HP harus 8 sampai 15 digit angka.');document.getElementById('no_hp').reportValidity();document.getElementById('no_hp').setCustomValidity('');return}const summary=document.getElementById('summary');summary.replaceChildren();Object.entries(labels).forEach(([key,label])=>{const dt=document.createElement('dt');dt.className='col-5 text-secondary fw-normal py-1';dt.textContent=label;const dd=document.createElement('dd');dd.className='col-7 fw-semibold py-1';dd.textContent=get(key);summary.append(dt,dd)});modal.show()};
document.getElementById('reviewBtn').addEventListener('click',review);document.getElementById('submitBtn').addEventListener('click',()=>form.requestSubmit());document.getElementById('jurusan').addEventListener('change',event=>{document.getElementById('majorHint').textContent=event.target.value?`Pilihan kamu: ${event.target.value}.`:'Pilih jurusan yang kamu minati.'});document.getElementById('nama_lengkap').addEventListener('input',event=>{document.getElementById('nameHint').textContent=event.target.value.trim()?`Nama terisi (${event.target.value.trim().length} karakter).`:'Nama akan muncul di konfirmasi.'});document.getElementById('nisn').addEventListener('keyup',event=>{event.target.value=event.target.value.replace(/\D/g,'').slice(0,10);event.target.classList.toggle('is-valid',/^\d{10}$/.test(event.target.value))});form.addEventListener('submit',event=>{if(!form.checkValidity()){event.preventDefault();form.classList.add('was-validated')}}); })();
</script></body></html>
