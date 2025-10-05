<?php
// 1. HUBUNGKAN KE DATABASE
include 'includes/koneksi.php';

// 2. AMBIL SEMUA DATA DARI DATABASE UNTUK HALAMAN INI

// Mengambil semua pengaturan website dari tabel site_settings
$settings_query = mysqli_query($conn, "SELECT * FROM site_settings");
$settings = [];
while ($row = mysqli_fetch_assoc($settings_query)) {
    $settings[$row['setting_name']] = $row['setting_value'];
}

// Mengambil data program, DIURUTKAN BERDASARKAN KOLOM 'urutan'
$programs = mysqli_query($conn, "SELECT * FROM program ORDER BY urutan ASC");
$programs_for_grid = mysqli_query($conn, "SELECT * FROM program ORDER BY urutan ASC LIMIT 6");

// Mengambil data fitur, DIURUTKAN BERDASARKAN KOLOM 'urutan'
$fitur = mysqli_query($conn, "SELECT * FROM fitur ORDER BY urutan ASC");

// Mengambil data galeri, DIURUTKAN BERDASARKAN KOLOM 'urutan'
$galeri = mysqli_query($conn, "SELECT * FROM galeri ORDER BY urutan ASC LIMIT 4");

// Mengambil data testimoni, DIURUTKAN BERDASARKAN KOLOM 'urutan'
$testimoni = mysqli_query($conn, "SELECT * FROM testimoni ORDER BY urutan ASC");

// Mengambil data materi, DIURUTKAN BERDASARKAN KOLOM 'urutan'
$materi = mysqli_query($conn, "SELECT * FROM materi ORDER BY urutan ASC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['site_title'] ?? 'EduBot - Bimbingan Belajar'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/mainStyle.css?v=<?php echo time(); ?>">
</head>

<body>
    <header class="header">
        <div class="header-container">
            <div class="logo">
                <a href="index.php"><img
                        src="<?php echo htmlspecialchars($settings['site_logo'] ?? 'assets/img/logo.png'); ?>"
                        alt="Logo"></a>
            </div>
            <nav class="nav">
                <ul class="nav-links">
                    <li><a href="#about" class="nav-link">Fitur</a></li>
                    <li class="nav-item has-dropdown">
                        <a href="#program" class="nav-link">Program <span class="arrow-down"></span></a>
                        <div class="mega-menu">
                            <div class="mega-menu-grid">
                                <?php while($prog = mysqli_fetch_assoc($programs)): ?>
                                <a href="menu/program_detail.php?id=<?php echo $prog['id']; ?>" class="mega-menu-item">
                                    <img src="<?php echo htmlspecialchars($prog['gambar']); ?>"
                                        alt="<?php echo htmlspecialchars($prog['nama_program']); ?>">
                                    <div class="mega-menu-item-content">
                                        <h4><?php echo htmlspecialchars($prog['nama_program']); ?></h4>
                                        <p style="text-align: justify;">
                                            <?php echo htmlspecialchars($prog['deskripsi_singkat']); ?></p>
                                    </div>
                                </a>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </li>
                    <li><a href="#galeri" class="nav-link">Galeri</a></li>
                    <li><a href="#materi" class="nav-link">Materi</a></li>
                </ul>
                <div class="nav-actions">
                    <a href="daftar.php" class="btn btn-secondary">DAFTAR SEKARANG!</a>
                </div>
            </nav>
            <button class="hamburger" id="hamburger-menu" aria-label="Buka Menu">
                <span class="hamburger-bar"></span><span class="hamburger-bar"></span><span
                    class="hamburger-bar"></span>
            </button>
        </div>
    </header>