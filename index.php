<?php 
require_once 'database.php';
$db = new Database();
$list_produk = $db->getAllProduk();
require_once 'layout/web_header.php'; 
?>

<div class="border-bottom border-maroon border-2 shadow-sm d-flex align-items-center" style="min-height: calc(100vh - 55px);">
    <div class="container py-5">
        <div class="row align-items-center g-5 px-3 px-md-5">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold lh-1 mb-3 text-maroon">Maroon Company: <br><span class="text-dark">Action Figure Expansion.</span></h1>
                <p class="lead text-muted mb-4">Masa depan investasi hobi ada di tangan Anda. Kami menghadirkan kurasi figur premium dengan nilai seni dan investasi tinggi bagi kolektor dunia.</p>
                <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                    <a href="#katalog" class="btn btn-maroon btn-lg px-5 rounded-pill shadow">Lihat Katalog</a>
                    <a href="tentang.php" class="btn btn-outline-dark btn-lg px-4 rounded-pill">Tentang Kami</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="foto/action_figure.png" class="img-fluid img-drop-shadow" style="max-height: 480px;" alt="Koleksi Utama">
            </div>
        </div>
    </div>
</div>

<section id="katalog" class="py-5">
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-end mb-4 px-3 px-md-5">
            <div>
                <h2 class="fw-bold mb-0 text-dark"><i class="bi bi-grid-3x3-gap-fill text-maroon me-2"></i>Katalog Produk</h2>
                <p class="text-muted mb-0">Unit koleksi terbaik yang tersedia saat ini.</p>
            </div>
            <span class="badge bg-maroon rounded-pill px-3 py-2"><?= count($list_produk) ?> Produk Tersedia</span>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 px-3 px-md-5">
            <?php if (empty($list_produk)): ?>
                <div class="col-12 text-center py-5 bg-light rounded-4 border border-dashed border-secondary">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mt-3">Katalog sedang diperbarui.</p>
                </div>
            <?php else: ?>
                <?php foreach ($list_produk as $produk): ?>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-lg hover-shadow transition overflow-hidden bg-white">
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 250px; overflow: hidden;">
                                <img src="<?= htmlspecialchars($produk['gambar']) ?>" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="<?= htmlspecialchars($produk['nama_figur']) ?>">
                            </div>
                            
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-light text-maroon border border-maroon small"><?= htmlspecialchars($produk['kategori']) ?></span>
                                    <span class="text-maroon fw-bold small">Stok: <?= htmlspecialchars($produk['stok']) ?></span>
                                </div>
                                <h5 class="card-title fw-bold text-dark mb-3"><?= htmlspecialchars($produk['nama_figur']) ?></h5>
                                <h4 class="text-maroon fw-bold">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></h4>
                            </div>
                            <div class="card-footer bg-white border-top-0 p-3 text-center">
                                <button type="button" class="btn btn-maroon w-100 rounded-pill py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $produk['id'] ?>">
                                    Detail Produk
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="modalDetail<?= $produk['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header border-bottom">
                                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-info-circle-fill text-maroon me-2"></i>Informasi Produk</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row align-items-center">
                                        <div class="col-md-5 text-center mb-3 mb-md-0">
                                            <img src="<?= htmlspecialchars($produk['gambar']) ?>" class="img-fluid rounded-4 shadow-sm" alt="img">
                                        </div>
                                        <div class="col-md-7">
                                            <span class="badge bg-maroon mb-2 px-3 py-2"><?= htmlspecialchars($produk['kategori']) ?></span>
                                            <h3 class="fw-bold text-dark mb-3"><?= htmlspecialchars($produk['nama_figur']) ?></h3>
                                            <h2 class="text-maroon fw-bold mb-4">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></h2>
                                            
                                            <div class="d-flex align-items-center mb-3 bg-light p-3 rounded-3 border">
                                                <i class="bi bi-box-seam fs-3 text-maroon me-3"></i>
                                                <div>
                                                    <h6 class="text-muted mb-0 small text-uppercase fw-bold">Status Stok</h6>
                                                    <span class="text-dark fw-bold fs-5"><?= htmlspecialchars($produk['stok']) ?> Unit Ready</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
    .hover-shadow:hover { 
        transform: translateY(-8px); 
        transition: 0.4s; 
        box-shadow: 0 1rem 3rem rgba(128, 0, 0, 0.15) !important;
        border-color: #800000 !important;
    }
</style>

<?php require_once 'layout/web_footer.php' ?>