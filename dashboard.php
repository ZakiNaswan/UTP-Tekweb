<?php 
require_once 'database.php';
$db = new Database();

// Proses Hapus Data (DELETE)
if (isset($_POST['delete_id'])) {
    $db->deleteProduk($_POST['delete_id']);
    header("Location: dashboard.php");
    exit();
}

$list_produk = $db->getAllProduk();
require_once 'layout/web_header.php'; 
?> 

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-0"><i class="bi bi-gear-fill text-maroon me-2"></i>Admin Dashboard</h3>
                    <p class="text-muted mb-0">Kelola inventaris dan katalog Maroon Action Figure</p>
                </div>
                <a href="tambah.php" class="btn btn-maroon rounded-pill px-4 shadow-sm fw-bold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                </a>
            </div>

            <div class="card shadow-lg border-0 bg-white rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light border-bottom border-maroon">
                                <tr>
                                    <th scope="col" class="ps-4 py-3 text-dark">#</th>
                                    <th scope="col" class="py-3 text-dark">Produk</th>
                                    <th scope="col" class="py-3 text-center text-dark">Kategori</th>
                                    <th scope="col" class="py-3 text-center text-dark">Harga (Rp)</th>
                                    <th scope="col" class="py-3 text-center text-dark">Stok</th>
                                    <th scope="col" class="py-3 text-center text-dark">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($list_produk as $index => $produk): ?>
                                <tr>
                                    <td class="ps-4 fw-medium text-muted"><?= $index + 1 ?></td>
                                    <td>
                                        <div class="d-flex align-items-center py-2">
                                            <div class="rounded me-3 overflow-hidden bg-light d-flex align-items-center justify-content-center border" style="width: 50px; height: 50px;">
                                                <img src="<?= htmlspecialchars($produk['gambar']) ?>" class="img-fluid" style="object-fit: cover; width: 100%; height: 100%;" alt="img">
                                            </div>
                                            <span class="fw-bold text-dark"><?= htmlspecialchars($produk['nama_figur']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-maroon px-3 py-2 rounded-pill border border-maroon">
                                            <?= htmlspecialchars($produk['kategori']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center fw-semibold text-maroon">
                                        <?= number_format($produk['harga'], 0, ',', '.') ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if($produk['stok'] > 0): ?>
                                            <span class="text-dark fw-medium"><?= htmlspecialchars($produk['stok']) ?> Unit</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Habis</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $produk['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-circle me-1" title="Edit Data">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form method="POST" action="" class="d-inline" onsubmit="return confirm('Peringatan: Yakin ingin menghapus figur <?= htmlspecialchars($produk['nama_figur']) ?>?');">
                                            <input type="hidden" name="delete_id" value="<?= $produk['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus Data">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($list_produk)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                        <p class="text-muted mb-0">Inventaris kosong. Silakan tambah produk baru.</p>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once 'layout/web_footer.php' ?>