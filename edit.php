<?php 
require_once 'database.php';
$db = new Database();

if (!isset($_GET['id'])) { header("Location: dashboard.php"); exit(); }
$id = $_GET['id'];
$produk = $db->getProduk($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($db->updateProduk($id, $_POST['nama_figur'], $_POST['kategori'], $_POST['harga'], $_POST['stok'], $_POST['gambar'])) {
        header("Location: dashboard.php"); exit();
    } else {
        $error = "Gagal memperbarui data produk.";
    }
}
require_once 'layout/web_header.php'; 
?>

<div class="container py-4 d-flex justify-content-center">
    <div class="card shadow-lg border-0 bg-white w-100 rounded-4" style="max-width: 600px;">
        <div class="card-body p-5">
            
            <div class="text-center mb-4">
                <div class="bg-warning bg-opacity-25 text-warning-emphasis rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-pencil-square fs-2"></i>
                </div>
                <h3 class="fw-bold text-dark mb-0">Edit Action Figure</h3>
            </div>
            
            <?php if(isset($error)) echo "<div class='alert alert-danger rounded-3'>$error</div>"; ?>

            <form method="POST" action="">
                <div class="form-floating mb-4">
                    <input type="text" class="form-control bg-light text-dark border-secondary rounded-3" id="nama_figur" name="nama_figur" value="<?= htmlspecialchars($produk['nama_figur'] ?? '') ?>" required>
                    <label for="nama_figur" class="text-muted">Nama Action Figure</label>
                </div>
                
                <div class="form-floating mb-4">
                    <select class="form-select bg-light text-dark border-secondary rounded-3" id="kategori" name="kategori" required>
                        <option value="" disabled>Pilih Kategori...</option>
                        <?php
                            $list_kategori = ['Anime & Manga', 'Superhero/Comic', 'Movie / TV Series', 'Video Game', 'Mecha / Robot', 'Limited Edition'];
                            foreach($list_kategori as $kat) {
                                $selected = ($produk['kategori'] == $kat) ? 'selected' : '';
                                echo "<option value=\"$kat\" $selected>$kat</option>";
                            }
                        ?>
                    </select>
                    <label for="kategori" class="text-muted">Kategori</label>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" class="form-control bg-light text-dark border-secondary rounded-3" id="harga" name="harga" value="<?= htmlspecialchars($produk['harga'] ?? '') ?>" min="0" required>
                            <label for="harga" class="text-muted">Harga (Rp)</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" class="form-control bg-light text-dark border-secondary rounded-3" id="stok" name="stok" value="<?= htmlspecialchars($produk['stok'] ?? '') ?>" min="0" required>
                            <label for="stok" class="text-muted">Jumlah Stok</label>
                        </div>
                    </div>
                </div>

                <div class="form-floating mb-4">
                    <input type="text" class="form-control bg-light text-dark border-secondary rounded-3" id="gambar" name="gambar" value="<?= htmlspecialchars($produk['gambar'] ?? '') ?>" required>
                    <label for="gambar" class="text-muted"><i class="bi bi-image me-2"></i>Link / Nama File Gambar</label>
                </div>

                <hr class="border-secondary border-opacity-25 my-4">

                <div class="d-flex gap-2">
                    <button class="btn btn-warning w-50 py-3 rounded-pill fw-bold text-dark shadow-sm" type="submit">Simpan Perubahan</button>
                    <a href="dashboard.php" class="btn btn-outline-secondary w-50 py-3 rounded-pill fw-bold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'layout/web_footer.php' ?>