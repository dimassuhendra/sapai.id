<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 

// PENTING: Ubah ORDER BY dari 'id' menjadi 'urutan'
$query = "SELECT * FROM testimoni ORDER BY urutan ASC";
$result = mysqli_query($conn, $query);
$testimonies = mysqli_fetch_all($result, MYSQLI_ASSOC);
$total_testimonies = count($testimonies);
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Kelola Testimoni</h2>
        <p>Atur urutan, tambah, edit, atau hapus testimoni yang tampil di halaman utama.</p>
    </div>

    <div class="content-block">
        <a href="tambah_testimoni.php" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Testimoni Baru
        </a>

        <div class="gallery-grid">
            <?php if ($total_testimonies > 0): ?>
            <?php foreach ($testimonies as $index => $row): ?>
            <div class="gallery-card">
                <img src="../<?php echo htmlspecialchars($row['foto_pengguna']); ?>"
                    alt="<?php echo htmlspecialchars($row['nama_pengguna']); ?>">
                <div class="gallery-card-info">
                    <h5><?php echo htmlspecialchars($row['nama_pengguna']); ?></h5>
                    <p><strong><?php echo htmlspecialchars($row['keterangan']); ?></strong></p>
                    <p class="testimonial-quote">
                        "<?php echo htmlspecialchars(substr($row['isi_testimoni'], 0, 100)) . '..."'; ?></p>
                    <div class="gallery-card-actions">

                        <div class="btn-group me-2" role="group">
                            <?php if ($index > 0): // Jangan tampilkan di item pertama ?>
                            <a href="proses/proses_urutkan.php?tabel=testimoni&id=<?php echo $row['id']; ?>&arah=naik"
                                class="btn btn-sm btn-info"><i class="fas fa-arrow-up"></i></a>
                            <?php endif; ?>

                            <?php if ($index < $total_testimonies - 1): // Jangan tampilkan di item terakhir ?>
                            <a href="proses/proses_urutkan.php?tabel=testimoni&id=<?php echo $row['id']; ?>&arah=turun"
                                class="btn btn-sm btn-info"><i class="fas fa-arrow-down"></i></a>
                            <?php endif; ?>
                        </div>

                        <a href="edit_testimoni.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="proses/proses_testimoni.php?aksi=hapus&id=<?php echo $row['id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Anda yakin ingin menghapus testimoni ini?');">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <p>Belum ada testimoni. Silakan tambahkan testimoni baru.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php 
include 'partials/footer.php'; 
?>