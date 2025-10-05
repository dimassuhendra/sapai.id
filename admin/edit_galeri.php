<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 

$id = $_GET['id'];
$query = "SELECT * FROM galeri WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$foto = mysqli_fetch_assoc($result);
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Edit Foto: <?php echo htmlspecialchars($foto['judul']); ?></h2>
    </div>

    <div class="content-block">
        <form action="proses/proses_galeri.php" method="POST" enctype="multipart/form-data" class="data-form">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id" value="<?php echo $foto['id']; ?>">
            <input type="hidden" name="gambar_lama" value="<?php echo $foto['path_gambar']; ?>">

            <div class="form-group">
                <label for="judul">Judul Foto</label>
                <input type="text" id="judul" name="judul" class="form-control"
                    value="<?php echo htmlspecialchars($foto['judul']); ?>" required>
            </div>

            <div class="form-group">
                <label for="deskripsi_singkat">Deskripsi Singkat (Opsional)</label>
                <textarea id="deskripsi_singkat" name="deskripsi_singkat" class="form-control"
                    rows="3"><?php echo htmlspecialchars($foto['deskripsi_singkat']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Gambar Saat Ini</label>
                <img src="../<?php echo htmlspecialchars($foto['path_gambar']); ?>" width="200" class="mb-2">
            </div>

            <div class="form-group">
                <label for="gambar">Ganti Gambar (Opsional)</label>
                <input type="file" id="gambar" name="gambar" class="form-control">
                <small>Biarkan kosong jika tidak ingin mengganti gambar.</small>
            </div>

            <a href="kelola_galeri.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update Foto</button>
        </form>
    </div>
</main>

<?php 
include 'partials/footer.php'; 
?>