<?php
// Sertakan koneksi
include '../includes/koneksi.php';

// Validasi ID dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Jika tidak ada ID, kembali ke halaman utama
    header("Location: ../index.php");
    exit();
}
$id = $_GET['id'];

// Ambil data program dari database berdasarkan ID
$query = "SELECT * FROM program WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$program = mysqli_fetch_assoc($result);

// Jika program dengan ID tersebut tidak ditemukan
if (!$program) {
    echo "Program tidak ditemukan.";
    exit();
}

// Proses list materi menjadi array
$materi_items = [];
$list_materi_raw = explode(';', $program['list_materi']);
foreach ($list_materi_raw as $item) {
    $parts = explode('|', $item);
    if (count($parts) == 2) {
        $materi_items[] = ['judul' => $parts[0], 'deskripsi' => $parts[1]];
    }
}

// Proses list target menjadi array
$target_items = explode(';', $program['list_target']);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($program['nama_program']); ?> - EduBot</title>
    <link rel="stylesheet" href="../assets/css/mainStyle.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../assets/css/menuStyle.css?v=<?php echo time(); ?>">
</head>

<body>

    <?php include '../header.php'; ?>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h1><?php echo htmlspecialchars($program['nama_program']); ?></h1>
                <p><?php echo htmlspecialchars($program['tagline']); ?></p>
                <div class="hero-buttons">
                    <a href="../register.php?program=<?php echo urlencode($program['nama_program']); ?>"
                        class="btn btn-primary">Daftar Program Ini</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="../<?php echo htmlspecialchars($program['gambar']); ?>"
                    alt="Ilustrasi <?php echo htmlspecialchars($program['nama_program']); ?>">
            </div>
        </section>

        <div class="page-container">
            <div class="page-content">
                <h2>Deskripsi Program</h2>
                <p><?php echo nl2br(htmlspecialchars($program['deskripsi_panjang'])); ?></p>

                <h2>Materi yang Akan Dipelajari</h2>
                <div class="curriculum-grid">
                    <?php foreach ($materi_items as $materi): ?>
                    <div class="feature-card">
                        <h3><?php echo htmlspecialchars($materi['judul']); ?></h3>
                        <p><?php echo htmlspecialchars($materi['deskripsi']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>

                <h2>Contoh Target Lulusan</h2>
                <ul>
                    <?php foreach ($target_items as $target): ?>
                    <li><?php echo htmlspecialchars(trim($target)); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <aside class="cta-sidebar">
                <h3>Paket Bimbingan Intensif</h3>
                <div class="price">
                    Rp <?php echo number_format($program['harga'], 0, ',', '.'); ?>
                    <span>/ Paket Lengkap</span>
                </div>
                <p>Termasuk akses materi selamanya, tryout berkala, dan sesi konsultasi personal.</p>
                <a href="../register.php?program=<?php echo urlencode($program['nama_program']); ?>"
                    class="btn btn-primary">Daftar Sekarang</a>
            </aside>
        </div>
    </main>

    <?php include '../footer.php'; ?>

</body>

</html>