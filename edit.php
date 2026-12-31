<?php
$base_url = '../';
require_once __DIR__ . '/../config/auth.php';
require_login($base_url);
require_once __DIR__ . '/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT * FROM layanan WHERE id_layanan = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$data = $res ? mysqli_fetch_assoc($res) : null;

if (!$data) {
    set_flash('danger', 'Data layanan tidak ditemukan.');
    header('Location: tampilan.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_layanan  = strtoupper(trim($_POST['kode_layanan'] ?? ''));
    $nama_layanan  = trim($_POST['nama_layanan'] ?? '');
    $satuan_tagih  = trim($_POST['satuan_tagih'] ?? '');
    $harga_standar = (float)str_replace(',', '.', $_POST['harga_standar'] ?? '0');
    $akun_coa      = trim($_POST['akun_coa'] ?? '');
    $kena_ppn      = isset($_POST['kena_ppn']) ? (int)$_POST['kena_ppn'] : 1;

    if ($kode_layanan === '' || $nama_layanan === '' || $satuan_tagih === '' || $akun_coa === '') {
        $error = 'Semua field wajib diisi.';
    } else {
        $upd = mysqli_prepare(
            $koneksi,
            "UPDATE layanan SET nama_layanan=?, kode_layanan=?, satuan_tagih=?, harga_standar=?, akun_coa=?, kena_ppn=?
             WHERE id_layanan=?"
        );
        mysqli_stmt_bind_param($upd, 'sssdsii', $nama_layanan, $kode_layanan, $satuan_tagih, $harga_standar, $akun_coa, $kena_ppn, $id);
        if (mysqli_stmt_execute($upd)) {
            set_flash('success', 'Data layanan berhasil diperbarui.');
            header('Location: tampilan.php');
            exit;
        } elseif (mysqli_errno($koneksi) === 1062) {
            $error = 'Kode layanan sudah digunakan oleh data lain.';
        } else {
            $error = 'Gagal memperbarui data: ' . mysqli_error($koneksi);
        }
    }
    $data = array_merge($data, $_POST);
}

$page_title    = 'Edit Layanan';
$page_subtitle = 'Perbarui data layanan logistik';
$active_menu   = 'layanan';
require __DIR__ . '/../includes/layout_top.php';
?>

<div class="card" style="max-width:680px;">
  <div class="card-header">
    <h3 class="card-title">Form Edit Layanan</h3>
    <a href="tampilan.php" class="btn btn-secondary btn-sm">&larr; Kembali</a>
  </div>
  <?php if ($error): ?>
    <div style="padding:16px 20px 0;"><div class="alert alert-danger" style="margin:0;"><?= e($error) ?></div></div>
  <?php endif; ?>
  <form method="POST" action="">
    <div class="form-body">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="kode_layanan">Kode Layanan *</label>
          <input class="form-control" type="text" id="kode_layanan" name="kode_layanan" maxlength="30" required value="<?= e($data['kode_layanan']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="satuan_tagih">Satuan Tagih *</label>
          <input class="form-control" type="text" id="satuan_tagih" name="satuan_tagih" maxlength="30" required value="<?= e($data['satuan_tagih']) ?>">
        </div>
        <div class="form-group form-span-2">
          <label class="form-label" for="nama_layanan">Nama Layanan *</label>
          <input class="form-control" type="text" id="nama_layanan" name="nama_layanan" maxlength="150" required value="<?= e($data['nama_layanan']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="harga_standar">Harga Standar (Rp) *</label>
          <input class="form-control" type="number" id="harga_standar" name="harga_standar" min="0" step="0.01" required value="<?= e($data['harga_standar']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="akun_coa">Akun COA *</label>
          <input class="form-control" type="text" id="akun_coa" name="akun_coa" maxlength="30" required value="<?= e($data['akun_coa']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="kena_ppn">Kena PPN</label>
          <select class="form-control" id="kena_ppn" name="kena_ppn">
            <option value="1" <?= ((int)$data['kena_ppn'] === 1) ? 'selected' : '' ?>>Ya</option>
            <option value="0" <?= ((int)$data['kena_ppn'] === 0) ? 'selected' : '' ?>>Tidak</option>
          </select>
        </div>
      </div>
    </div>
    <div class="form-footer">
      <a href="tampilan.php" class="btn btn-secondary">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/../includes/layout_bottom.php'; ?>
