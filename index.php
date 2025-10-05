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

    <main>
        <section class="hero">
            <div class="hero-content">
                <h1><?php echo htmlspecialchars($settings['hero_title'] ?? 'Judul Hero Default'); ?></h1>
                <p><?php echo htmlspecialchars($settings['hero_subtitle'] ?? 'Subtitle Hero Default.'); ?></p>
                <div class="hero-buttons">
                    <a href="<?php echo htmlspecialchars($settings['hero_button1_link'] ?? '#'); ?>"
                        class="btn btn-primary"><?php echo htmlspecialchars($settings['hero_button1_text'] ?? 'Tombol 1'); ?></a>
                    <a href="<?php echo htmlspecialchars($settings['hero_button2_link'] ?? '#'); ?>"
                        class="btn btn-secondary"><?php echo htmlspecialchars($settings['hero_button2_text'] ?? 'Tombol 2'); ?></a>
                </div>
            </div>
            <div class="hero-image">
                <img src="<?php echo htmlspecialchars($settings['hero_image'] ?? 'assets/img/hero.gif'); ?>"
                    alt="Ilustrasi Edukasi">
            </div>
        </section>

        <section id="about" class="about">
            <?php while($f = mysqli_fetch_assoc($fitur)): ?>
            <div class="about-card card-tint-blue"
                onclick="window.location.href='<?php echo htmlspecialchars($f['link_url']); ?>'">
                <img src="<?php echo htmlspecialchars($f['ikon']); ?>"
                    alt="<?php echo htmlspecialchars($f['judul']); ?>">
                <h3><?php echo htmlspecialchars($f['judul']); ?></h3>
                <p><?php echo htmlspecialchars($f['deskripsi']); ?></p>
            </div>
            <?php endwhile; ?>
        </section>

        <section id="program" class="section program-section">
            <div class="section-header">
                <h2 class="section-title">
                    <?php echo htmlspecialchars($settings['program_section_title'] ?? 'Program Unggulan'); ?></h2>
            </div>
            <div class="program-grid">
                <?php while($prog_grid = mysqli_fetch_assoc($programs_for_grid)): ?>
                <div class="card">
                    <img src="<?php echo htmlspecialchars($prog_grid['gambar']); ?>"
                        alt="<?php echo htmlspecialchars($prog_grid['nama_program']); ?>" class="card-img">
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($prog_grid['nama_program']); ?></h3>
                        <p><?php echo htmlspecialchars($prog_grid['deskripsi_singkat']); ?></p>
                        <a href="menu/program_detail.php?id=<?php echo $prog_grid['id']; ?>"
                            class="btn btn-secondary">Lihat Detail</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </section>

        <section id="galeri" class="section gallery-section">
            <div class="section-header">
                <h2 class="section-title">
                    <?php echo htmlspecialchars($settings['gallery_section_title'] ?? 'Galeri Kegiatan'); ?></h2>
            </div>
            <div class="gallery-grid">
                <?php while($g = mysqli_fetch_assoc($galeri)): ?>
                <a href="<?php echo htmlspecialchars($g['path_gambar']); ?>" class="gallery-image-link">
                    <img src="<?php echo htmlspecialchars($g['path_gambar']); ?>"
                        alt="<?php echo htmlspecialchars($g['judul']); ?>">
                </a>
                <?php endwhile; ?>
            </div>
        </section>

        <section id="testimoni" class="section testimoni-section">
            <div class="section-header">
                <h2 class="section-title">
                    <?php echo htmlspecialchars($settings['testimonial_section_title'] ?? 'Apa Kata Mereka'); ?></h2>
            </div>
            <div class="testimoni-carousel">
                <?php while($t = mysqli_fetch_assoc($testimoni)): ?>
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="<?php echo htmlspecialchars($t['foto_pengguna']); ?>"
                            alt="<?php echo htmlspecialchars($t['nama_pengguna']); ?>" class="testimonial-photo">
                        <div class="testimonial-info">
                            <h4><?php echo htmlspecialchars($t['nama_pengguna']); ?></h4>
                            <span><?php echo htmlspecialchars($t['keterangan']); ?></span>
                        </div>
                    </div>
                    <div class="testimonial-body">
                        <blockquote>
                            <p style="text-align: justify;">"<?php echo htmlspecialchars($t['isi_testimoni']); ?>"</p>
                        </blockquote>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </section>

        <section id="materi" class="section materi-section">
            <div class="section-header">
                <h2 class="section-title">Materi Pembelajaran</h2>
                <div class="carousel-nav">
                    <button id="scroll-left" class="nav-button"><i class="fas fa-chevron-left"></i></button>
                    <button id="scroll-right" class="nav-button"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            <div class="materi-carousel-container">
                <div class="materi-carousel-track">
                    <?php while($m = mysqli_fetch_assoc($materi)): ?>
                    <div class="card carousel-card">
                        <img src="<?php echo htmlspecialchars($m['gambar_materi']); ?>"
                            alt="<?php echo htmlspecialchars($m['judul_materi']); ?>" class="card-img">
                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($m['judul_materi']); ?></h3>
                            <p><?php echo htmlspecialchars($m['deskripsi']); ?></p>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; // Pastikan footer.php juga sudah dinamis jika diperlukan ?>


    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Lightbox untuk Galeri
        const galleryLinks = document.querySelectorAll('.gallery-image-link');
        galleryLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();

                const lightbox = document.createElement('div');
                lightbox.id = 'lightbox';

                lightbox.innerHTML = `
                    <div class="lightbox-content">
                        <img src="${link.href}" alt="${link.querySelector('img').alt}">
                        <span class="close">&times;</span>
                    </div>
                `;
                document.body.appendChild(lightbox);

                const closeLightbox = () => lightbox.remove();
                lightbox.querySelector('.close').addEventListener('click', closeLightbox);
                lightbox.addEventListener('click', (e) => {
                    if (e.target.id === 'lightbox') {
                        closeLightbox();
                    }
                });
            });
        });

        // Hamburger Menu
        const hamburger = document.getElementById('hamburger-menu');
        const navMenu = document.querySelector('.nav');
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
        // JavaScript untuk Materi Carousel
        const track = document.querySelector('.materi-carousel-track');
        const scrollLeftBtn = document.getElementById('scroll-left');
        const scrollRightBtn = document.getElementById('scroll-right');

        if (track) {
            scrollLeftBtn.addEventListener('click', () => {
                // Scroll ke kiri sebesar lebar satu kartu + gap
                const cardWidth = track.querySelector('.carousel-card').offsetWidth;
                track.scrollBy({
                    left: -(cardWidth + 32),
                    behavior: 'smooth'
                }); // 32 adalah 2rem gap
            });

            scrollRightBtn.addEventListener('click', () => {
                // Scroll ke kanan sebesar lebar satu kartu + gap
                const cardWidth = track.querySelector('.carousel-card').offsetWidth;
                track.scrollBy({
                    left: cardWidth + 32,
                    behavior: 'smooth'
                });
            });
        }

    });
    </script>
</body>

</html>