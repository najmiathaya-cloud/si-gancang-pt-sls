<?php
$base_url = '../';
require_once __DIR__ . '/../config/auth.php';
require_login($base_url);
require_once __DIR__ . '/koneksi.php';

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT * FROM layanan
         WHERE nama_layanan LIKE ? OR kode_layanan LIKE ? OR satuan_tagih LIKE ? OR akun_coa LIKE ?
         ORDER BY id_layanan ASC"
    );
    mysqli_stmt_bind_param($stmt, 'ssss', $like, $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY id_layanan ASC");
}

$rows = [];
if ($result) {
    while ($r = mysqli_fetch_assoc($result)) {
        $rows[] = $r;
    }
}

$page_title    = 'Master Data Layanan';
$page_subtitle = 'Pengelolaan data layanan logistik';
$active_menu   = 'layanan';
require __DIR__ . '/../includes/layout_top.php';
?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Daftar Layanan (<?= count($rows) ?>)</h3>
    <div class="toolbar">
      <form method="GET" class="search-form">
        <input type="text" name="q" class="form-control" value="<?= e($q) ?>" placeholder="Cari kode / nama layanan...">
        <button type="submit" class="btn btn-secondary">Cari</button>
        <?php if ($q !== ''): ?>
          <a href="tampilan.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
      </form>
      <a href="tambah.php" class="btn btn-primary">+ Tambah Layanan</a>
    </div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:60px;">No</th>
          <th>Kode Layanan</th>
          <th>Nama Layanan</th>
          <th>Satuan Tagih</th>
          <th class="text-right">Harga Standar</th>
          <th>Akun COA</th>
          <th>Kena PPN</th>
          <th style="width:140px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="8" class="empty-state">Belum ada data layanan.</td></tr>
        <?php else: $no = 1; foreach ($rows as $d): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><span class="badge badge-gray"><?= e($d['kode_layanan']) ?></span></td>
            <td><strong><?= e($d['nama_layanan']) ?></strong></td>
            <td><?= e($d['satuan_tagih']) ?></td>
            <td class="text-right"><?= format_rupiah($d['harga_standar']) ?></td>
            <td><?= e($d['akun_coa']) ?></td>
            <td>
              <?php if ((int)$d['kena_ppn'] === 1): ?>
                <span class="badge badge-green">Ya</span>
              <?php else: ?>
                <span class="badge badge-gray">Tidak</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="action-group">
                <a href="edit.php?id=<?= (int)$d['id_layanan'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus.php?id=<?= (int)$d['id_layanan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus layanan <?= e($d['nama_layanan']) ?>?')">Hapus</a>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../includes/layout_bottom.php'; ?>
