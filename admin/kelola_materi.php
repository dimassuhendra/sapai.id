<?php
include 'partials/header.php';
include 'partials/sidebar.php';

// Ambil data materi urut berdasarkan kolom urutan
$query = "SELECT * FROM materi ORDER BY urutan ASC";
$result = mysqli_query($conn, $query);
$materi = mysqli_fetch_all($result, MYSQLI_ASSOC);
$total_materi = count($materi);
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Kelola Materi</h2>
        <p>Atur urutan, tambah, edit, atau hapus materi pembelajaran.</p>
    </div>

    <div class="content-block">
        <a href="tambah_materi.php" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Materi Baru
        </a>

        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
        <?php endif; ?>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Urutan</th>
                    <th>Thumbnail</th>
                    <th>Judul Materi</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>File Download</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_materi > 0): ?>
                <?php foreach ($materi as $index => $row): ?>
                <tr>
                    <td class="text-center">
                        <?php if ($index > 0): ?>
                        <a href="proses/proses_urutkan.php?tabel=materi&id=<?= $row['id'] ?>&arah=naik">
                            <i class="fas fa-arrow-up"></i>
                        </a>
                        <?php endif; ?>

                        <p class="m-0"><?= $row['urutan'] ?></p>

                        <?php if ($index < $total_materi - 1): ?>
                        <a href="proses/proses_urutkan.php?tabel=materi&id=<?= $row['id'] ?>&arah=turun">
                            <i class="fas fa-arrow-down"></i>
                        </a>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php 
                        $gambar_path = "../" . htmlspecialchars($row['gambar_materi']);
                        if (!empty($row['gambar_materi']) && file_exists($gambar_path)): ?>
                        <img src="<?= $gambar_path; ?>" alt="Thumbnail" width="80"
                            style="vertical-align: middle; margin-right: 10px; border-radius: 4px;">
                        <?php else: ?>
                        <img src="../assets/img/materi/default.jpg" alt="Default Thumbnail" width="80">
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($row['judul_materi']); ?></td>

                    <td><?= htmlspecialchars(strtoupper($row['kategori'])); ?></td>

                    <td><?= htmlspecialchars(mb_strimwidth($row['deskripsi'], 0, 60, "...")); ?></td>

                    <td>
                        <?php 
                        $file_path = "../" . htmlspecialchars($row['nama_file']);
                        if (!empty($row['nama_file']) && file_exists($file_path)): ?>
                        <a href="<?= $file_path; ?>" download>Unduh File</a>
                        <?php else: ?>
                        <span style="color: #999;">Tidak ada</span>
                        <?php endif; ?>
                    </td>

                    <td class="action-buttons">
                        <a href="edit_materi.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="proses/proses_materi.php?aksi=hapus&id=<?= $row['id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus materi ini?');">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Belum ada materi yang ditambahkan.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include 'partials/footer.php'; ?>