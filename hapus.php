<?php
$base_url = '../';
require_once __DIR__ . '/../config/auth.php';
require_login($base_url);
require_once __DIR__ . '/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM layanan WHERE id_layanan = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (mysqli_stmt_execute($stmt)) {
        set_flash('success', 'Data layanan berhasil dihapus.');
    } elseif (mysqli_errno($koneksi) === 1451) {
        set_flash('danger', 'Data layanan tidak dapat dihapus karena masih terkait dengan kontrak, detail invoice, atau laporan.');
    } else {
        set_flash('danger', 'Gagal menghapus data: ' . mysqli_error($koneksi));
    }
}
header('Location: tampilan.php');
exit;
