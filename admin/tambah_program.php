<?php 
// Panggil semua file layout
include 'partials/header.php'; 
include 'partials/sidebar.php'; 
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Tambah Program Baru</h2>
        <p>Isi semua detail program di bawah ini secara lengkap.</p>
    </div>

    <div class="content-block">
        <form action="proses/proses_program.php" method="POST" enctype="multipart/form-data" class="data-form">
            <input type="hidden" name="aksi" value="tambah">

            <div class="form-group">
                <label for="nama_program">Nama Program</label>
                <input type="text" id="nama_program" name="nama_program" class="form-control" required
                    placeholder="Contoh: Bimbingan Sekolah Kedinasan">
            </div>

            <div class="form-group">
                <label for="tagline">Tagline (Teks singkat di bawah judul)</label>
                <input type="text" id="tagline" name="tagline" class="form-control" required
                    placeholder="Contoh: Wujudkan mimpimu menjadi abdi negara...">
            </div>

            <div class="form-group">
                <label for="deskripsi_singkat">Deskripsi Singkat (untuk di menu)</label>
                <textarea id="deskripsi_singkat" name="deskripsi_singkat" class="form-control" rows="3" required
                    placeholder="Deskripsi singkat maksimal 50 karakter..."></textarea>
            </div>

            <div class="form-group">
                <label for="deskripsi_panjang">Deskripsi Panjang (untuk di halaman detail)</label>
                <textarea id="deskripsi_panjang" name="deskripsi_panjang" class="form-control" rows="8" required
                    placeholder="Jelaskan program secara detail di sini..."></textarea>
            </div>

            <div class="form-group">
                <label for="harga">Harga (Hanya Angka)</label>
                <input type="number" id="harga" name="harga" class="form-control" required
                    placeholder="Contoh: 2500000">
            </div>

            <div class="form-group">
                <label for="list_materi">Materi yang Dipelajari</label>
                <textarea id="list_materi" name="list_materi" class="form-control" rows="5" required></textarea>
                <small>Gunakan format: <strong>Judul1|Deskripsi1;Judul2|Deskripsi2;</strong> (Pisahkan item dengan titik
                    koma, dan pisahkan judul-deskripsi dengan tanda | )</small>
            </div>

            <div class="form-group">
                <label for="list_target">Contoh Target Lulusan</label>
                <textarea id="list_target" name="list_target" class="form-control" rows="3" required></textarea>
                <small>Gunakan format: <strong>Target 1;Target 2;Target 3;</strong> (Pisahkan setiap item dengan titik
                    koma)</small>
            </div>

            <div class="form-group">
                <label for="gambar">Gambar Program (Hero Image)</label>
                <input type="file" id="gambar" name="gambar" class="form-control" required>
                <small>Unggah gambar dengan format JPG, PNG, atau GIF.</small>
            </div>

            <a href="kelola_program.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Program</button>
        </form>
    </div>
</main>

<?php 
// Panggil footer
include 'partials/footer.php'; 
?>