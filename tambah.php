<?php 
require_once 'database.php';
$db = new Database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($db->insertProduk($_POST['nama_figur'], $_POST['kategori'], $_POST['harga'], $_POST['stok'], $_POST['gambar'])) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Gagal menambahkan produk ke dalam sistem.";
    }
}

require_once 'layout/web_header.php'; 
?>

<div class="container py-4 d-flex justify-content-center">
    <div class="card shadow-lg border-0 bg-white w-100 rounded-4" style="max-width: 600px;">
        <div class="card-body p-5">
            
            <div class="text-center mb-4">
                <div class="bg-maroon bg-opacity-10 text-maroon rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-box-seam-fill fs-2"></i>
                </div>
                <h3 class="fw-bold text-dark mb-0">Tambah Action Figure</h3>
                <p class="text-muted small">Masukkan detail produk baru ke katalog Maroon</p>
            </div>
            
            <?php if(isset($error)) echo "<div class='alert alert-danger rounded-3 fw-semibold'>$error</div>"; ?>

            <form method="POST" action="">
                <div class="form-floating mb-4">
                    <input type="text" class="form-control bg-light text-dark border-secondary rounded-3" id="nama_figur" name="nama_figur" placeholder="Nama" required>
                    <label for="nama_figur" class="text-muted"><i class="bi bi-tag-fill me-2"></i>Nama Action Figure</label>
                </div>
                
                <div class="form-floating mb-4">
                    <select class="form-select bg-light text-dark border-secondary rounded-3" id="kategori" name="kategori" required>
                        <option value="" disabled selected>Pilih Kategori...</option>
                        <option value="Anime & Manga">Anime & Manga</option>
                        <option value="Superhero/Comic">Superhero / Comic</option>
                        <option value="Movie / TV Series">Movie / TV Series</option>
                        <option value="Video Game">Video Game</option>
                        <option value="Mecha / Robot">Mecha / Robot</option>
                        <option value="Limited Edition">Limited Edition</option>
                    </select>
                    <label for="kategori" class="text-muted"><i class="bi bi-collection-fill me-2"></i>Kategori</label>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-7">
                        <div class="form-floating">
                            <input type="number" class="form-control bg-light text-dark border-secondary rounded-3" id="harga" name="harga" placeholder="Harga" min="0" required>
                            <label for="harga" class="text-muted"><i class="bi bi-cash-stack me-2"></i>Harga (Rp)</label>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-floating">
                            <input type="number" class="form-control bg-light text-dark border-secondary rounded-3" id="stok" name="stok" placeholder="Stok" min="0" required>
                            <label for="stok" class="text-muted"><i class="bi bi-boxes me-2"></i>Jumlah Stok</label>
                        </div>
                    </div>
                </div>

                <div class="form-floating mb-4">
                    <input type="text" class="form-control bg-light text-dark border-secondary rounded-3" id="gambar" name="gambar" placeholder="URL" required>
                    <label for="gambar" class="text-muted"><i class="bi bi-image me-2"></i>Link URL / Nama File Gambar</label>
                </div>

                <hr class="border-secondary border-opacity-25 my-4">

                <div class="d-flex gap-2">
                    <button class="btn btn-maroon w-50 py-3 rounded-pill fw-bold shadow-sm" type="submit">Simpan Produk</button>
                    <a href="dashboard.php" class="btn btn-outline-secondary w-50 py-3 rounded-pill fw-bold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'layout/web_footer.php' ?>