<?php
include 'partials/header.php';
include 'partials/sidebar.php';

// Ambil semua data pendaftar dan gabungkan dengan nama program
$sql = "SELECT pendaftar.*, program.nama_program 
        FROM pendaftar
        JOIN program ON pendaftar.id_program = program.id
        ORDER BY pendaftar.tanggal_daftar DESC";
$result = mysqli_query($conn, $sql);
$pendaftar_list = mysqli_fetch_all($result, MYSQLI_ASSOC);
$total_pendaftar = count($pendaftar_list);
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Kelola Pendaftar</h2>
        <p>Lihat dan kelola data pendaftar yang sudah mendaftar melalui website.</p>
    </div>

    <div class="content-block">
        <!-- <a href="#" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Pendaftar Baru (Manual)
            </a> -->

        <?php if ($total_pendaftar > 0) : ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Pendaftaran</th>
                    <th>Nama Pendaftar</th>
                    <th>Program</th>
                    <th>WhatsApp</th>
                    <th>Harga</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendaftar_list as $row) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nomor_pendaftaran']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_program']); ?></td>
                    <td><?php echo htmlspecialchars($row['no_whatsapp']); ?></td>
                    <td>Rp <?php echo number_format($row['harga_saat_pendaftaran'], 0, ',', '.'); ?></td>
                    <td><?php echo date('d M Y', strtotime($row['tanggal_daftar'])); ?></td>
                    <td>
                        <a href="https://api.whatsapp.com/send?phone=<?php echo htmlspecialchars($row['no_whatsapp']); ?>&text=Halo%20*<?php echo urlencode($row['nama_lengkap']); ?>*,%0AKami%20dari%20Sapai.id%20ingin%20menginformasikan%20bahwa%20pendaftaran%20Anda%20untuk%20program%20*<?php echo urlencode($row['nama_program']); ?>*%20telah%20kami%20terima%20dengan%20nomor%20pendaftaran%20*<?php echo urlencode($row['nomor_pendaftaran']); ?>*.%0AHarga%20program%20sebesar%20Rp%20<?php echo urlencode(number_format($row['harga_saat_pendaftaran'], 0, ',', '.')); ?>.%0AMohon%20tunggu%20instruksi%20selanjutnya%20terkait%20pembayaran.%0ATerima%20kasih.%0A%0AAdmin%20Sapai.id"
                            target="_blank" class="btn btn-sm btn-success">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <form action="hapus_pendaftar.php" method="POST" style="display:inline-block;">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus pendaftar ini?');">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else : ?>
        <p class="text-center">Belum ada pendaftar yang masuk.</p>
        <?php endif; ?>
    </div>
</main>

<?php
include 'partials/footer.php';
?>