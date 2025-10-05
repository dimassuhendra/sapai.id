<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 

$id = $_GET['id'];
$query = "SELECT * FROM testimoni WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$testimoni = mysqli_fetch_assoc($result);
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Edit Testimoni: <?php echo htmlspecialchars($testimoni['nama_pengguna']); ?></h2>
    </div>

    <div class="content-block">
        <form action="proses/proses_testimoni.php" method="POST" enctype="multipart/form-data" class="data-form">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id" value="<?php echo $testimoni['id']; ?>">
            <input type="hidden" name="gambar_lama" value="<?php echo $testimoni['foto_pengguna']; ?>">

            <div class="form-group">
                <label for="nama_pengguna">Nama Pengguna</label>
                <input type="text" id="nama_pengguna" name="nama_pengguna" class="form-control"
                    value="<?php echo htmlspecialchars($testimoni['nama_pengguna']); ?>" required>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan" class="form-control"
                    value="<?php echo htmlspecialchars($testimoni['keterangan']); ?>" required>
            </div>

            <div class="form-group">
                <label for="isi_testimoni">Isi Testimoni</label>
                <textarea id="isi_testimoni" name="isi_testimoni" class="form-control" rows="5"
                    required><?php echo htmlspecialchars($testimoni['isi_testimoni']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Foto Saat Ini</label>
                <img src="../<?php echo htmlspecialchars($testimoni['foto_pengguna']); ?>" width="100" class="mb-2"
                    style="border-radius: 50%;">
            </div>

            <div class="form-group">
                <label for="gambar">Ganti Foto (Opsional)</label>
                <input type="file" id="gambar" name="gambar" class="form-control">
                <small>Biarkan kosong jika tidak ingin mengganti foto.</small>
            </div>

            <a href="kelola_testimoni.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update Testimoni</button>
        </form>
    </div>
</main>

<?php 
include 'partials/footer.php'; 
?>