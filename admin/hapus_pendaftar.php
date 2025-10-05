<?php
session_start();
include '../includes/koneksi.php';

// Pastikan admin sudah login
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id_pendaftar = mysqli_real_escape_string($conn, $_POST['id']);
    
    $sql = "DELETE FROM pendaftar WHERE id = '$id_pendaftar'";
    
    if (mysqli_query($conn, $sql)) {
        header('Location: kelola_pendaftar.php?status=success');
    } else {
        header('Location: kelola_pendaftar.php?status=error');
    }
    exit();
} else {
    header('Location: kelola_pendaftar.php');
    exit();
}
?>