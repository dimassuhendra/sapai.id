<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 

$query = "SELECT * FROM fitur ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Kelola Fitur Unggulan</h2>
        <p>Edit ikon, judul, dan deskripsi untuk tiga kartu fitur di halaman depan.</p>
    </div>

    <div class="content-block">
        <div class="gallery-grid">
            <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="gallery-card">
                <img src="../<?php echo htmlspecialchars($row['ikon']); ?>"
                    alt="<?php echo htmlspecialchars($row['judul']); ?>"
                    style="height: 80px; width: 80px; object-fit: contain; margin: 1rem auto;">
                <div class="gallery-card-info">
                    <h5><?php echo htmlspecialchars($row['judul']); ?></h5>
                    <p><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                    <div class="gallery-card-actions">
                        <a href="edit_fitur.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm">
                            <i class="fas fa-edit"></i> Edit Fitur
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php else: ?>
            <p>Data fitur tidak ditemukan. Harap isi tabel `fitur` di database terlebih dahulu.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php 
include 'partials/footer.php'; 
?>