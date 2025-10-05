<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Les Privat - EduBot</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/mainStyle.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../assets/css/menuStyle.css?v=<?php echo time(); ?>">
</head>

<body>

    <?php include '../header.php'; ?>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h1>Les Privat Fleksibel & Terpersonalisasi</h1>
                <p>Dapatkan bimbingan eksklusif dari tutor terbaik kami, sesuai dengan jadwal dan kebutuhan belajar
                    Anda.</p>
                <div class="hero-buttons">
                    <a href="#daftar" class="btn btn-primary">Pesan Sesi Sekarang</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="../assets/img/privat.png" alt="Ilustrasi Les Privat">
            </div>
        </section>

        <div class="page-container">
            <div class="page-content">
                <h2>Deskripsi Program</h2>
                <p>Program Les Privat EduBot memberikan perhatian penuh dan pembelajaran yang sepenuhnya disesuaikan
                    dengan kebutuhan individu. Dengan bimbingan satu-satu, siswa dapat belajar dengan ritme sendiri,
                    fokus pada materi yang dianggap sulit, dan mendapatkan penjelasan mendalam secara personal untuk
                    meraih pemahaman maksimal.</p>

                <h2>Keunggulan Les Privat Kami</h2>
                <div class="curriculum-grid">
                    <div class="feature-card">
                        <h3>Jadwal Fleksibel</h3>
                        <p>Atur jadwal belajar Anda sendiri yang paling sesuai dengan aktivitas harian Anda.</p>
                    </div>
                    <div class="feature-card">
                        <h3>Tutor Pilihan Terbaik</h3>
                        <p>Belajar dengan tutor ahli di bidangnya yang sudah melalui proses seleksi ketat.</p>
                    </div>
                    <div class="feature-card">
                        <h3>Kurikulum Personalisasi</h3>
                        <p>Materi pembelajaran dirancang khusus untuk mengejar target akademis dan mengatasi kelemahan
                            Anda.</p>
                    </div>
                    <div class="feature-card">
                        <h3>Laporan Perkembangan</h3>
                        <p>Dapatkan laporan rutin mengenai kemajuan belajar Anda dari tutor secara langsung.</p>
                    </div>
                </div>

                <h2>Mata Pelajaran Tersedia</h2>
                <ul>
                    <li>Matematika (SD, SMP, SMA)</li>
                    <li>Fisika (SMP, SMA)</li>
                    <li>Kimia (SMP, SMA)</li>
                    <li>Biologi (SMP, SMA)</li>
                    <li>Bahasa Inggris (Semua Jenjang)</li>
                    <li>Persiapan Ujian Sekolah & UTBK</li>
                </ul>
            </div>

            <aside class="cta-sidebar" id="daftar">
                <h3>Paket Les Privat</h3>
                <div class="price">
                    Rp 150.000
                    <span>/ Sesi 90 Menit</span>
                </div>
                <p>Termasuk modul belajar digital, bank soal, dan konsultasi pekerjaan rumah (PR).</p>
                <a href="#" class="btn btn-primary">Hubungi Konsultan</a>
            </aside>
        </div>
    </main>

    <?php include '../footer.php'; ?>

</body>

</html>