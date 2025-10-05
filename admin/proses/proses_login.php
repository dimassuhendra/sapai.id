<?php
// 1. Selalu mulai dengan session
session_start();

// 2. Sertakan file koneksi (path diubah karena file ini sekarang ada di dalam subfolder)
include '../../includes/koneksi.php';

// 3. Pastikan request datang dari metode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Arahkan kembali ke login.php di folder admin
    header('Location: ../login.php');
    exit();
}

// 4. Ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];

// 5. Gunakan prepared statement untuk keamanan
$sql = "SELECT * FROM admin WHERE username = ?";

if ($stmt = mysqli_prepare($conn, $sql)) {
    mysqli_stmt_bind_param($stmt, "s", $username);
    
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            // 6. Verifikasi password
            if (password_verify($password, $user['password'])) {
                // Jika berhasil: buat session dan redirect ke dashboard
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $user['username'];
                // Arahkan ke index.php di folder admin
                header("Location: ../index.php");
                exit();
            }
        }
    }
}

// 7. Jika sampai sini, artinya login gagal
$_SESSION['login_error'] = "Username atau password salah.";
// Arahkan kembali ke login.php di folder admin
header("Location: ../login.php");
exit();
?>