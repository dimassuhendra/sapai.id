<?php 
// Panggil semua file layout
include 'partials/header.php'; 
include 'partials/sidebar.php'; 

// Ambil ID dari URL dan validasi
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Redirect atau tampilkan error jika ID tidak valid
    header("Location: kelola_program.php");
    exit();
}
$id = $_GET['id'];

// Query untuk mengambil data program yang akan diedit
$query = "SELECT * FROM program WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$program = mysqli_fetch_assoc($result);

// Jika program tidak ditemukan
if (!$program) {
    echo "Program tidak ditemukan.";
    exit();
}
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Edit Program: <?php echo htmlspecialchars($program['nama_program']); ?></h2>
    </div>

    <div class="content-block">
        <form action="proses/proses_program.php" method="POST" enctype="multipart/form-data" class="data-form">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id" value="<?php echo $program['id']; ?>">
            <input type="hidden" name="gambar_lama" value="<?php echo $program['gambar']; ?>">

            <div class="form-group">
                <label for="nama_program">Nama Program</label>
                <input type="text" id="nama_program" name="nama_program" class="form-control"
                    value="<?php echo htmlspecialchars($program['nama_program']); ?>" required>
            </div>

            <div class="form-group">
                <label for="tagline">Tagline (Teks singkat di bawah Judul)</label>
                <input type="text" id="tagline" name="tagline" class="form-control"
                    value="<?php echo htmlspecialchars($program['tagline']); ?>" required>
            </div>

            <div class="form-group">
                <label for="deskripsi_singkat">Deskripsi Singkat (untuk di menu)</label>
                <textarea id="deskripsi_singkat" name="deskripsi_singkat" class="form-control" rows="3"
                    required><?php echo htmlspecialchars($program['deskripsi_singkat']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="deskripsi_panjang">Deskripsi Panjang (untuk di halaman detail)</label>
                <textarea id="deskripsi_panjang" name="deskripsi_panjang" class="form-control" rows="8"
                    required><?php echo htmlspecialchars($program['deskripsi_panjang']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="harga">Harga (Hanya Angka)</label>
                <input type="number" id="harga" name="harga" class="form-control"
                    value="<?php echo htmlspecialchars($program['harga']); ?>" required>
            </div>

            <div class="form-group">
                <label for="list_materi">Materi yang Dipelajari</label>
                <textarea id="list_materi" name="list_materi" class="form-control" rows="5"
                    required><?php echo htmlspecialchars($program['list_materi']); ?></textarea>
                <small>Format: <strong>Judul1|Deskripsi1;Judul2|Deskripsi2;</strong></small>
            </div>

            <div class="form-group">
                <label for="list_target">Contoh Target Lulusan</label>
                <textarea id="list_target" name="list_target" class="form-control" rows="3"
                    required><?php echo htmlspecialchars($program['list_target']); ?></textarea>
                <small>Format: <strong>Target 1;Target 2;Target 3;</strong></small>
            </div>

            <div class="form-group">
                <label>Gambar Saat Ini</label>
                <img src="../<?php echo htmlspecialchars($program['gambar']); ?>" width="150" class="mb-2">
            </div>

            <div class="form-group">
                <label for="gambar">Unggah Gambar Baru (Opsional)</label>
                <input type="file" id="gambar" name="gambar" class="form-control">
                <small>Biarkan kosong jika tidak ingin mengubah gambar.</small>
            </div>

            <a href="kelola_program.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update Program</button>
        </form>
    </div>
</main>

<?php 
// Panggil footer
include 'partials/footer.php'; 
?>