<?php
// 1. Mulai session
session_start();

// 2. Sertakan file koneksi di sini agar semua halaman yang memakai header ini otomatis terkoneksi
// Pastikan path-nya benar dari lokasi file header.php
include_once __DIR__ . '/../../includes/koneksi.php';

// 3. PERLINDUNGAN HALAMAN ADMIN
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SAPAI.ID</title>
    <link rel="stylesheet" href="assets/admin_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="admin-wrapper">
        <header class="admin-header">
            <div class="header-title">SAPAI.ID Administrator</div>
            <div class="header-user">
                <span>Selamat datang, **Admin**!</span>
                <a href="logout.php" class="btn-logout">Logout <i class="fas fa-sign-out-alt"></i></a>
            </div>
        </header>