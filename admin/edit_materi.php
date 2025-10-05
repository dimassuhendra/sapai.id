<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 
include '../includes/koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM materi WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$materi = mysqli_fetch_assoc($result);

if (!$materi) {
    die("Materi tidak ditemukan.");
}
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Edit Materi: <?php echo htmlspecialchars($materi['judul_materi']); ?></h2>
    </div>

    <div class="content-block">
        <form action="proses/proses_materi.php" method="POST" enctype="multipart/form-data" class="data-form">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id" value="<?php echo $materi['id']; ?>">
            <input type="hidden" name="urutan" value="<?php echo $materi['urutan']; ?>">
            <input type="hidden" name="file_lama" value="<?php echo htmlspecialchars($materi['nama_file']); ?>">
            <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($materi['gambar_materi']); ?>">

            <div class="form-group">
                <label for="judul_materi">Judul Materi</label>
                <input type="text" id="judul_materi" name="judul_materi" class="form-control"
                    value="<?php echo htmlspecialchars($materi['judul_materi']); ?>" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <input type="text" id="kategori" name="kategori" class="form-control"
                    value="<?php echo htmlspecialchars($materi['kategori']); ?>" required>
            </div>

            <div class="form-group">
                <label for="deskripsi_singkat">Deskripsi Singkat</label>
                <textarea id="deskripsi_singkat" name="deskripsi_singkat" class="form-control" rows="2"
                    required><?php echo htmlspecialchars($materi['deskripsi_singkat']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Lengkap (Isi Materi)</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="6"
                    required><?php echo htmlspecialchars($materi['deskripsi']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Thumbnail Saat Ini</label>
                <img src="../<?php echo htmlspecialchars($materi['gambar_materi']); ?>" width="150" class="mb-2">
                <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
                <small>Biarkan kosong jika tidak ingin mengganti thumbnail.</small>
            </div>

            <div class="form-group">
                <label>File Materi Saat Ini:</label>
                <?php if (!empty($materi['nama_file'])): ?>
                <a href="../<?php echo htmlspecialchars($materi['nama_file']); ?>" download>Unduh File Materi</a>
                <?php else: ?>
                <p>Tidak ada file diunggah.</p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="materi">Unggah File Materi Baru (PDF, Opsional)</label>
                <input type="file" id="materi" name="materi" class="form-control" accept=".pdf">
            </div>

            <div class="form-group">
                <label for="link_download">Link Download Eksternal (Opsional)</label>
                <input type="url" id="link_download" name="link_download" class="form-control"
                    value="<?php echo htmlspecialchars($materi['link_download']); ?>">
            </div>

            <a href="kelola_materi.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update Materi</button>
        </form>
    </div>
</main>

<?php 
include 'partials/footer.php';
?>