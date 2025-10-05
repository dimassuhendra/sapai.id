<?php
// Koneksi ke database
include 'includes/koneksi.php';

// Ambil ID materi dari parameter URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query untuk mendapatkan data materi
$sql = "SELECT * FROM materi WHERE id = $id";
$result = mysqli_query($conn, $sql);

// Periksa apakah query berhasil dan ada hasilnya
if (!$result) {
    die("Error dalam query: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) === 0) {
    header("Location: materi.php?error=not_found");
    exit();
}

$materi = mysqli_fetch_assoc($result);
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($materi['judul_materi']); ?> - EduBot</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/mainStyle.css?v=<?php echo time(); ?>">
    <style>
    /* Tambahan style inline untuk memastikan perubahan terlihat */
    :root {
        --primary-color: #3b82f6;
        --primary-dark: #2563eb;
        --secondary-color: #64748b;
        --accent-color: #f59e0b;
        --light-bg: #f8fafc;
        --dark-text: #1e293b;
        --light-text: #64748b;
        --border-color: #e2e8f0;
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    body {
        font-family: 'Poppins', sans-serif;
        line-height: 1.6;
        color: var(--dark-text);
        background: var(--light-bg);
        margin: 0;
        padding: 0;
    }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <div class="logo">
                <a href="index.php">
                    <img src="assets/img/logo.png" alt="EduBot Logo">
                </a>
            </div>
            <nav class="nav" id="mainNav">
                <ul class="nav-links">
                    <li><a href="index.php" class="nav-link">Beranda</a></li>
                    <li class="nav-item has-dropdown">
                        <a href="program.php" class="nav-link">Program <span class="arrow-down"></span></a>
                    </li>
                    <li><a href="materi.php" class="nav-link">Materi</a></li>
                    <li><a href="galeri.php" class="nav-link">Galeri</a></li>
                    <li><a href="testimoni.php" class="nav-link">Testimoni</a></li>
                </ul>
                <div class="nav-actions">
                    <a href="login.php" class="btn btn-secondary">Masuk</a>
                    <a href="daftar.php" class="btn btn-primary">Daftar</a>
                </div>
            </nav>
            <button class="hamburger" id="hamburgerMenu">
                <span class="hamburger-bar"></span>
                <span class="hamburger-bar"></span>
                <span class="hamburger-bar"></span>
            </button>
        </div>
    </header>

    <!-- Materi Header dengan Gelombang -->
    <div class="materi-header-new">
        <div class="container">
            <div class="header-content">
                <span class="kategori-badge"><?php echo htmlspecialchars(strtoupper($materi['kategori'])); ?></span>
                <h1 class="materi-title"><?php echo htmlspecialchars($materi['judul_materi']); ?></h1>
                <p class="materi-description"><?php echo htmlspecialchars($materi['deskripsi_singkat']); ?></p>
            </div>
        </div>

        <!-- Gelombang -->
        <div class="wave-divider">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"
                    class="shape-fill"></path>
            </svg>
        </div>
    </div>

    <!-- Breadcrumb -->
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <i class="fas fa-chevron-right"></i>
            <a href="materi.php">Materi</a>
            <i class="fas fa-chevron-right"></i>
            <span><?php echo htmlspecialchars($materi['judul_materi']); ?></span>
        </div>
    </div>

    <!-- Main Content -->
    <main class="materi-detail-section">
        <div class="container">
            <div class="materi-container">
                <!-- Konten Utama -->
                <div class="content-card">
                    <div class="materi-content">
                        <div class="formatted-content">
                            <?php 
                            if (!empty($materi['deskripsi'])) {
                                echo nl2br(htmlspecialchars($materi['deskripsi']));
                            } else {
                                echo "<p class='text-center'>Deskripsi materi tidak tersedia.</p>";
                            }
                            ?>
                        </div>
                    </div>

                    <?php if (!empty($materi['nama_file']) || !empty($materi['link_download'])) : ?>
                    <div class="download-section">
                        <h3>Download Materi</h3>
                        <div class="download-buttons">
                            <?php if (!empty($materi['nama_file'])) : ?>
                            <a href="uploads/<?php echo htmlspecialchars($materi['nama_file']); ?>" class="btn-download"
                                download>
                                <i class="fas fa-download"></i> Download PDF
                            </a>
                            <?php endif; ?>
                            <?php if (!empty($materi['link_download'])) : ?>
                            <a href="<?php echo htmlspecialchars($materi['link_download']); ?>" class="btn-secondary"
                                target="_blank">
                                <i class="fas fa-external-link-alt"></i> Akses Online
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="content-navigation">
                        <a href="materi.php" class="nav-btn">
                            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Materi
                        </a>
                        <a href="#" class="nav-btn" id="share-btn">
                            <i class="fas fa-share-alt"></i> Bagikan
                        </a>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="sidebar">
                    <div class="info-card">
                        <h3><i class="fas fa-info-circle"></i> Informasi Materi</h3>

                        <div class="info-item">
                            <i class="fas fa-layer-group"></i>
                            <div class="info-content">
                                <div class="info-label">Kategori</div>
                                <div class="info-value"><?php echo htmlspecialchars($materi['kategori']); ?></div>
                            </div>
                        </div>

                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <div class="info-content">
                                <div class="info-label">Durasi Baca</div>
                                <div class="info-value">± 15 menit</div>
                            </div>
                        </div>

                        <div class="info-item">
                            <i class="fas fa-file-alt"></i>
                            <div class="info-content">
                                <div class="info-label">Format</div>
                                <div class="info-value">PDF & Teks</div>
                            </div>
                        </div>
                    </div>

                    <div class="info-card">
                        <h3><i class="fas fa-graduation-cap"></i> Materi Terkait</h3>
                        <p style="margin-bottom: 1rem; color: var(--light-text);">Jelajahi materi lainnya dalam kategori
                            yang sama</p>
                        <a href="materi.php?kategori=<?php echo urlencode($materi['kategori']); ?>" class="nav-btn"
                            style="display: block; text-align: center;">
                            <i class="fas fa-book-open"></i> Lihat Semua Materi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include 'footer.php'; // Pastikan footer.php juga sudah dinamis jika diperlukan ?>


    <script>
    // JavaScript untuk fungsionalitas tambahan
    document.getElementById('share-btn').addEventListener('click', function(e) {
        e.preventDefault();
        if (navigator.share) {
            navigator.share({
                title: '<?php echo addslashes($materi['judul_materi']); ?>',
                text: '<?php echo addslashes($materi['deskripsi_singkat']); ?>',
                url: window.location.href
            }).catch(console.error);
        } else {
            alert('Fitur berbagi tidak didukung di browser Anda. Silakan salin URL dari address bar.');
        }
    });

    // Hamburger menu
    const hamburger = document.getElementById('hamburgerMenu');
    const nav = document.getElementById('mainNav');

    if (hamburger && nav) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            nav.classList.toggle('active');
        });
    }
    </script>
</body>

</html>