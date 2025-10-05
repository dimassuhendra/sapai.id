<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 

// PENTING: Ubah ORDER BY dari 'id' menjadi 'urutan'
$query = "SELECT * FROM program ORDER BY urutan ASC";
$result = mysqli_query($conn, $query);
$programs = mysqli_fetch_all($result, MYSQLI_ASSOC);
$total_programs = count($programs);
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Kelola Program</h2>
        <p>Atur urutan, tambah, edit, atau hapus program.</p>
    </div>

    <div class="content-block">
        <a href="tambah_program.php" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Program Baru
        </a>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Urutan</th>
                    <th>Nama Program</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_programs > 0): ?>
                <?php foreach ($programs as $index => $row): ?>
                <tr>
                    <td class="text-center">
                        <?php if ($index > 0): // Jangan tampilkan di item pertama ?>
                        <a href="proses/proses_urutkan.php?tabel=program&id=<?php echo $row['id']; ?>&arah=naik"
                            class="btn-sort"><i class="fas fa-arrow-up"></i></a>
                        <?php endif; ?>

                        <?php if ($index < $total_programs - 1): // Jangan tampilkan di item terakhir ?>
                        <a href="proses/proses_urutkan.php?tabel=program&id=<?php echo $row['id']; ?>&arah=turun"
                            class="btn-sort"><i class="fas fa-arrow-down"></i></a>
                        <?php endif; ?>
                    </td>
                    <td>
                        <img src="../<?php echo htmlspecialchars($row['gambar']); ?>" alt="Gambar" width="60"
                            style="vertical-align: middle; margin-right: 10px; border-radius: 4px;">
                        <?php echo htmlspecialchars($row['nama_program']); ?>
                    </td>
                    <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="edit_program.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm"><i
                                class="fas fa-edit"></i> Edit</a>
                        <a href="proses/proses_program.php?aksi=hapus&id=<?php echo $row['id']; ?>"
                            class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?');"><i
                                class="fas fa-trash"></i> Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">Belum ada program.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php 
include 'partials/footer.php'; 
?>