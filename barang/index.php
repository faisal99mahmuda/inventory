<?php
// =====================================================
// barang/index.php — menampilkan SELURUH data barang
// Pertemuan 11: + tombol Tambah, kolom Aksi (Ubah), dan b.id
// =====================================================
require __DIR__ . '/../config/app.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';

$pageTitle  = 'Data Barang';
$activeMenu = 'barang';

// Query: ambil barang + nama kategorinya (JOIN), urut berdasarkan nama.
// b.id ditambahkan karena dibutuhkan untuk link Ubah (edit.php?id=...)
$sql = "SELECT b.id, b.kode_barang, b.nama_barang, k.nama_kategori,
               b.satuan, b.harga, b.stok, b.stok_minimum
        FROM barang b
        JOIN kategori k ON k.id = b.kategori_id
        ORDER BY b.nama_barang ASC";

// Query ini tidak memuat input pengguna, jadi query() masih aman dipakai
$daftarBarang = $pdo->query($sql)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <div class="card-header">
        <h2>Daftar Barang</h2>
        <div class="header-actions">
            <span class="badge badge-info"><?= count($daftarBarang) ?> barang</span>
            <a href="<?= BASE_URL ?>/barang/tambah.php" class="btn btn-primary btn-sm">+ Tambah Barang</a>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($daftarBarang) === 0): ?>
                <tr><td colspan="9" class="empty">Belum ada data barang.</td></tr>
            <?php endif; ?>

            <?php foreach ($daftarBarang as $i => $b): ?>
                <?php $menipis = (int) $b['stok'] <= (int) $b['stok_minimum']; ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><span class="code"><?= e($b['kode_barang']) ?></span></td>
                    <td><?= e($b['nama_barang']) ?></td>
                    <td><?= e($b['nama_kategori']) ?></td>
                    <td><?= e($b['satuan']) ?></td>
                    <td class="text-right"><?= rupiah($b['harga']) ?></td>
                    <td class="text-right"><?= angka($b['stok']) ?></td>
                    <td>
                        <?php if ($menipis): ?>
                            <span class="badge badge-danger">Menipis</span>
                        <?php else: ?>
                            <span class="badge badge-success">Aman</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= BASE_URL ?>/barang/edit.php?id=<?= (int) $b['id'] ?>"
                           class="btn btn-light btn-sm">✏️ Ubah</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>