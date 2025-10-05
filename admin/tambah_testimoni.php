<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Tambah Testimoni Baru</h2>
    </div>

    <div class="content-block">
        <form action="proses/proses_testimoni.php" method="POST" enctype="multipart/form-data" class="data-form">
            <input type="hidden" name="aksi" value="tambah">

            <div class="form-group">
                <label for="nama_pengguna">Nama Pengguna</label>
                <input type="text" id="nama_pengguna" name="nama_pengguna" class="form-control" required
                    placeholder="Contoh: Budi Santoso">
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan" class="form-control" required
                    placeholder="Contoh: Siswa Kelas 12 atau Alumni 2024">
            </div>

            <div class="form-group">
                <label for="isi_testimoni">Isi Testimoni</label>
                <textarea id="isi_testimoni" name="isi_testimoni" class="form-control" rows="5" required></textarea>
            </div>

            <div class="form-group">
                <label for="gambar">Foto Pengguna</label>
                <input type="file" id="gambar" name="gambar" class="form-control" required>
                <small>Gunakan rasio 1:1 (persegi). Format: JPG, PNG, GIF.</small>
            </div>

            <a href="kelola_testimoni.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Testimoni</button>
        </form>
    </div>
</main>

<?php 
include 'partials/footer.php'; 
?>