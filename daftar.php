<?php
// Hubungkan ke database
include 'includes/koneksi.php';

// Ambil semua data program dari database untuk ditampilkan di form
$program_list_query = mysqli_query($conn, "SELECT id, nama_program, harga, deskripsi_singkat FROM program ORDER BY urutan ASC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Bimbel - EduBot</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/mainStyle.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/sign-inupStyle.css?v=<?php echo time(); ?>">
    <style>
    .auth-container {
        flex-direction: row-reverse;
    }

    .info-content .harga-box {
        background-color: #f0f5ff;
        border-left: 4px solid #3674B5;
        padding: 15px;
        margin-top: 20px;
        border-radius: 8px;
        text-align: left;
        display: none;
        font-size: 1rem;
    }

    .info-content .harga-box h4 {
        margin: 0 0 5px;
        color: #3674B5;
    }

    .info-content .harga-box p {
        font-size: 0.9em;
        margin: 0;
        color: #444;
    }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="auth-info">
            <div class="info-content">
                <div class="logo">
                    <img src="assets/img/logo.png" alt="Logo EduBot">
                </div>
                <h1>Ayo Mulai Perjalanan Belajarmu!</h1>
                <p>Isi formulir pendaftaran ini untuk bergabung dan meraih prestasi terbaikmu bersama kami.</p>
                <div id="harga-info-box" class="harga-box">
                    <h4 id="program-nama">Pilih Programmu</h4>
                    <p id="program-deskripsi">Informasi harga dan deskripsi program akan muncul di sini setelah kamu
                        memilih.</p>
                </div>
            </div>
        </div>
        <div class="auth-form">
            <div class="form-wrapper">
                <h2>Formulir Pendaftaran</h2>
                <p class="sub-heading">Lengkapi data diri dan pilih program yang kamu inginkan.</p>

                <form action="proses_pendaftaran.php" method="POST">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap"
                                required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" placeholder="Masukkan alamat email" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="no_whatsapp">Nomor WhatsApp</label>
                        <div class="input-icon">
                            <i class="fab fa-whatsapp"></i>
                            <input type="tel" id="no_whatsapp" name="no_whatsapp" placeholder="cth: 6281234567890"
                                required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="program_dipilih">Pilih Program</label>
                        <div class="input-icon">
                            <i class="fas fa-graduation-cap"></i>
                            <select id="program_dipilih" name="program_dipilih" required>
                                <option value="">-- Pilih Program --</option>
                                <?php while ($program = mysqli_fetch_assoc($program_list_query)) : ?>
                                <option value="<?php echo htmlspecialchars($program['id']); ?>"
                                    data-harga="<?php echo htmlspecialchars($program['harga']); ?>"
                                    data-deskripsi="<?php echo htmlspecialchars($program['deskripsi_singkat']); ?>"
                                    data-nama="<?php echo htmlspecialchars($program['nama_program']); ?>">
                                    <?php echo htmlspecialchars($program['nama_program']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
                    <a href="index.php" class="btn btn-secondary mt-1">Kembali ke Beranda</a>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const programSelect = document.getElementById('program_dipilih');
        const hargaInfoBox = document.getElementById('harga-info-box');
        const programNama = document.getElementById('program-nama');
        const programDeskripsi = document.getElementById('program-deskripsi');

        programSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const harga = selectedOption.getAttribute('data-harga');
            const deskripsi = selectedOption.getAttribute('data-deskripsi');
            const nama = selectedOption.getAttribute('data-nama');

            if (harga) {
                programNama.innerHTML =
                    `${nama}<br><span style="font-size:1.5rem; font-weight:700; color:#4a90e2;">Rp ${parseInt(harga).toLocaleString('id-ID')}</span>`;
                programDeskripsi.textContent = deskripsi;
                hargaInfoBox.style.display = 'block';
            } else {
                hargaInfoBox.style.display = 'none';
            }
        });
    });
    </script>
</body>

</html>