<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Tambah Foto Baru ke Galeri</h2>
    </div>

    <div class="content-block">
        <form action="proses/proses_galeri.php" method="POST" enctype="multipart/form-data" class="data-form">
            <input type="hidden" name="aksi" value="tambah">

            <div class="form-group">
                <label for="judul">Judul Foto</label>
                <input type="text" id="judul" name="judul" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="deskripsi_singkat">Deskripsi Singkat (Opsional)</label>
                <textarea id="deskripsi_singkat" name="deskripsi_singkat" class="form-control" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="gambar">File Gambar</label>
                <input type="file" id="gambar" name="gambar" class="form-control" required>
                <small>Gunakan rasio 1:1 (persegi) untuk hasil terbaik. Format: JPG, PNG, GIF.</small>
            </div>

            <a href="kelola_galeri.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan ke Galeri</button>
        </form>
    </div>
</main>

<?php 
include 'partials/footer.php'; 
?>