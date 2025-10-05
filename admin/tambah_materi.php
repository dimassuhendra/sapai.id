<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Tambah Materi Baru</h2>
    </div>

    <div class="content-block">
        <form action="proses/proses_materi.php" method="POST" enctype="multipart/form-data" class="data-form">
            <input type="hidden" name="aksi" value="tambah">

            <div class="form-group">
                <label for="judul_materi">Judul Materi</label>
                <input type="text" id="judul_materi" name="judul_materi" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori (Contoh: SD, SMP, SMA, UMUM)</label>
                <input type="text" id="kategori" name="kategori" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="deskripsi_singkat">Deskripsi Singkat</label>
                <textarea id="deskripsi_singkat" name="deskripsi_singkat" class="form-control" rows="2"
                    required></textarea>
                <small>Deskripsi ini akan tampil di halaman utama.</small>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Lengkap (Isi Materi)</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="6" required></textarea>
                <small>Konten lengkap yang akan tampil di halaman baca materi.</small>
            </div>

            <div class="form-group">
                <label for="gambar">Gambar Thumbnail</label>
                <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*" required>
                <small>Gunakan rasio 4:3 (misal: 800x600px). Format: JPG, PNG, GIF.</small>
            </div>

            <div class="form-group">
                <label for="materi">Unggah File Materi (PDF, Opsional)</label>
                <input type="file" id="materi" name="materi" class="form-control" accept=".pdf">
                <small>Unggah file PDF dari komputer Anda.</small>
            </div>

            <div class="form-group">
                <label for="link_download">Atau Link Download Eksternal (Opsional)</label>
                <input type="url" id="link_download" name="link_download" class="form-control"
                    placeholder="Contoh: https://drive.google.com/materi.pdf">
                <small>Hanya isi salah satu: unggah file atau link eksternal.</small>
            </div>

            <a href="kelola_materi.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Materi</button>
        </form>
    </div>
</main>

<?php 
include 'partials/footer.php';
?>