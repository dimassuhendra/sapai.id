<?php
// Mulai session untuk bisa membaca pesan error
session_start();

// Jika admin SUDAH login, langsung redirect ke dashboard
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit();
}

// Ambil pesan error dari session (jika ada)
$error_message = '';
if (isset($_SESSION['login_error'])) {
    $error_message = $_SESSION['login_error'];
    // Hapus pesan error dari session agar tidak muncul lagi saat halaman di-refresh
    unset($_SESSION['login_error']);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Login - EduBot</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/mainStyle.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../assets/css/sign-inupStyle.css?v=<?php echo time(); ?>">
</head>

<body>
    <div class="auth-container">
        <div class="auth-info">
            <div class="info-content">
                <div class="logo">
                    <img src="../assets/img/logo.png" alt="Logo EduBot">
                </div>
                <h1>Selamat Datang Administrator!</h1>
                <p>Silakan masuk untuk mengelola konten, pengguna, dan pengaturan website.</p>
            </div>
        </div>
        <div class="auth-form">
            <div class="form-wrapper">
                <h2>Masuk Administrator</h2>
                <p class="sub-heading">Gunakan username dan password admin yang terdaftar.</p>

                <?php if (!empty($error_message)): ?>
                <div class="error-banner">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
                <?php endif; ?>

                <form action="proses/proses_login.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-icon">
                            <i class="fas fa-user-shield"></i>
                            <input type="text" id="username" name="username" placeholder="Masukkan username admin"
                                required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-icon">
                            <i class="fas fa-key"></i>
                            <input type="password" id="password" name="password" placeholder="Masukkan password admin"
                                required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>