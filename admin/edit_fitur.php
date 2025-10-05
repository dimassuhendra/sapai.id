<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 

$id = $_GET['id'];
$query = "SELECT * FROM fitur WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$fitur = mysqli_fetch_assoc($result);
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Edit Fitur: <?php echo htmlspecialchars($fitur['judul']); ?></h2>
    </div>

    <div class="content-block">
        <form action="proses/proses_fitur.php" method="POST" enctype="multipart/form-data" class="data-form">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id" value="<?php echo $fitur['id']; ?>">
            <input type="hidden" name="gambar_lama" value="<?php echo $fitur['ikon']; ?>">

            <div class="form-group">
                <label for="judul">Judul Fitur</label>
                <input type="text" id="judul" name="judul" class="form-control"
                    value="<?php echo htmlspecialchars($fitur['judul']); ?>" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Singkat</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"
                    required><?php echo htmlspecialchars($fitur['deskripsi']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="link_url">Link Tujuan (Saat kartu di-klik)</label>
                <input type="text" id="link_url" name="link_url" class="form-control"
                    value="<?php echo htmlspecialchars($fitur['link_url']); ?>" required>
                <small>Contoh: `menu/chatbot.php` atau `materi.php`</small>
            </div>

            <div class="form-group">
                <label>Ikon Saat Ini</label>
                <img src="../<?php echo htmlspecialchars($fitur['ikon']); ?>" width="80" class="mb-2"
                    style="background-color: #f0f2f5; padding: 10px; border-radius: 8px;">
            </div>

            <div class="form-group">
                <label for="gambar">Ganti Ikon (Opsional)</label>
                <input type="file" id="gambar" name="gambar" class="form-control">
                <small>Biarkan kosong jika tidak ingin mengganti ikon. Ukuran ideal 100x100px.</small>
            </div>

            <a href="kelola_fitur.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update Fitur</button>
        </form>
    </div>
</main>

<?php 
include 'partials/footer.php'; 
?>