<?php
// LOGIKA UNTUK TOMBOL KEMBALI
if (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) {
    if (strpos($_SERVER['HTTP_REFERER'], 'localhost/chatbot/') !== false) {
        $previous_page = $_SERVER['HTTP_REFERER'];
    } else {
        $previous_page = 'index.php';
    }
} else {
    $previous_page = 'index.php';
}
// AKHIR LOGIKA TOMBOL KEMBALI

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ... (sisa kode register Anda)
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Siswa - EduBot</title>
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
                <h1>Satu Langkah Lagi!</h1>
                <p>Buat akun Anda untuk mengakses ribuan materi, latihan soal, dan fitur canggih lainnya.</p>
            </div>
        </div>
        <div class="auth-form">
            <div class="form-wrapper">
                <a href="<?php echo htmlspecialchars($previous_page); ?>" class="back-link">&larr; Kembali</a>

                <h2>Buat Akun Siswa Baru</h2>
                <p class="sub-heading">Pendaftaran cepat, gratis, dan mudah.</p>

                <?php if (isset($error_message)): ?>
                <div class="error-banner"><?php echo $error_message; ?></div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="nama_lengkap" name="nama_lengkap"
                                placeholder="Masukkan nama lengkapmu" required>
                        </div>
                    </div>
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
                            <input type="password" id="password" name="password" placeholder="Buat password yang kuat"
                                required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
                </form>
                <p class="text-center">
                    Sudah punya akun? <a href="login.php">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</body>

</html>