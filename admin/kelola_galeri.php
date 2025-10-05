<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 

// PENTING: Ubah ORDER BY dari 'id' menjadi 'urutan'
$query = "SELECT * FROM galeri ORDER BY urutan ASC";
$result = mysqli_query($conn, $query);
$galeri = mysqli_fetch_all($result, MYSQLI_ASSOC);
$total_galeri = count($galeri);
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Kelola Galeri</h2>
        <p>Atur urutan, tambah, edit, atau hapus foto di galeri kegiatan.</p>
    </div>

    <div class="content-block">
        <a href="tambah_galeri.php" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Foto Baru
        </a>

        <div class="gallery-grid">
            <?php if ($total_galeri > 0): ?>
            <?php foreach ($galeri as $index => $row): ?>
            <div class="gallery-card">
                <img src="../<?php echo htmlspecialchars($row['path_gambar']); ?>"
                    alt="<?php echo htmlspecialchars($row['judul']); ?>">
                <div class="gallery-card-info">
                    <h5><?php echo htmlspecialchars($row['judul']); ?></h5>
                    <p><?php echo htmlspecialchars($row['deskripsi_singkat']); ?></p>
                    <div class="gallery-card-actions">

                        <div class="btn-group me-2" role="group">
                            <?php if ($index > 0): // Jangan tampilkan di item pertama ?>
                            <a href="proses/proses_urutkan.php?tabel=galeri&id=<?php echo $row['id']; ?>&arah=naik"
                                class="btn btn-sm btn-info"><i class="fas fa-arrow-up"></i></a>
                            <?php endif; ?>

                            <?php if ($index < $total_galeri - 1): // Jangan tampilkan di item terakhir ?>
                            <a href="proses/proses_urutkan.php?tabel=galeri&id=<?php echo $row['id']; ?>&arah=turun"
                                class="btn btn-sm btn-info"><i class="fas fa-arrow-down"></i></a>
                            <?php endif; ?>
                        </div>

                        <a href="edit_galeri.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="proses/proses_galeri.php?aksi=hapus&id=<?php echo $row['id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Anda yakin ingin menghapus foto ini?');">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <p>Belum ada foto di galeri. Silakan tambahkan foto baru.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php 
include 'partials/footer.php'; 
?>