<?php
session_start();

// LOGIKA UNTUK TOMBOL KEMBALI
// Cek apakah ada halaman perujuk (referer) dan pastikan itu dari situs kita sendiri
if (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) {
    // Untuk keamanan, pastikan perujuk berasal dari domain Anda sendiri
    // Gantilah 'localhost' dengan nama domain Anda saat online
    if (strpos($_SERVER['HTTP_REFERER'], 'localhost/chatbot/') !== false) {
        $previous_page = $_SERVER['HTTP_REFERER'];
    } else {
        $previous_page = 'index.php'; // Jika dari situs lain, arahkan ke index
    }
} else {
    $previous_page = 'index.php'; // Jika tidak ada perujuk, arahkan ke index
}
// AKHIR LOGIKA TOMBOL KEMBALI

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ... (sisa kode login Anda)
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun Siswa - EduBot</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/mainStyle.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/sign-inupStyle.css?v=<?php echo time(); ?>">
</head>

<body>
    <div class="auth-container">
        <div class="auth-info">
            <div class="info-content">
                <div class="logo">
                    <a href="index.php"><img src="assets/img/logo.png" alt="Logo EduBot"></a>
                </div>
                <h1>Selamat Datang Kembali!</h1>
                <p>Masuk untuk melanjutkan petualangan belajar Anda dan raih prestasi terbaik bersama kami.</p>
            </div>
        </div>
        <div class="auth-form">
            <div class="form-wrapper">
                <a href="<?php echo htmlspecialchars($previous_page); ?>" class="back-link">&larr; Kembali</a>

                <h2>Masuk Akun Siswa</h2>
                <p class="sub-heading">Gunakan email dan password yang terdaftar.</p>

                <?php if (isset($error_message)): ?>
                <div class="error-banner"><?php echo $error_message; ?></div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" placeholder="contoh@email.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" placeholder="Masukkan password Anda"
                                required>
                        </div>
                    </div>
                    <div class="form-options">
                        <a href="#">Lupa Password?</a>
                    </div>
                    <button type="submit" class="btn btn-primary">Masuk Sekarang</button>
                </form>
                <p class="text-center">
                    Belum punya akun? <a href="register.php">Daftar gratis di sini</a>
                </p>
            </div>
        </div>
    </div>
</body>

</html>