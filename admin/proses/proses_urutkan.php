<?php
session_start();
include '../../includes/koneksi.php';

// Validasi input
$tabel = $_GET['tabel'] ?? null;
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$arah = $_GET['arah'] ?? null;

// Daftar tabel yang diizinkan untuk diurutkan (demi keamanan)
$allowed_tables = ['program', 'galeri', 'materi', 'testimoni', 'fitur'];
if (!$id || !$arah || !in_array($tabel, $allowed_tables)) {
    header("Location: ../index.php"); // Redirect jika input tidak valid
    exit();
}

// 1. Dapatkan urutan item saat ini
$query_current = "SELECT urutan FROM $tabel WHERE id = ?";
$stmt_current = mysqli_prepare($conn, $query_current);
mysqli_stmt_bind_param($stmt_current, "i", $id);
mysqli_stmt_execute($stmt_current);
$result_current = mysqli_stmt_get_result($stmt_current);
$item_current = mysqli_fetch_assoc($result_current);
$urutan_current = $item_current['urutan'];

// 2. Tentukan item target untuk ditukar
if ($arah == 'naik') {
    $operator = '<';
    $order_direction = 'DESC'; // Cari urutan terbesar yang lebih kecil dari urutan saat ini
} else {
    $operator = '>';
    $order_direction = 'ASC'; // Cari urutan terkecil yang lebih besar dari urutan saat ini
}

$query_target = "SELECT id, urutan FROM $tabel WHERE urutan $operator ? ORDER BY urutan $order_direction LIMIT 1";
$stmt_target = mysqli_prepare($conn, $query_target);
mysqli_stmt_bind_param($stmt_target, "i", $urutan_current);
mysqli_stmt_execute($stmt_target);
$result_target = mysqli_stmt_get_result($stmt_target);
$item_target = mysqli_fetch_assoc($result_target);

// 3. Jika item target ditemukan, tukar urutan mereka
if ($item_target) {
    $urutan_target = $item_target['urutan'];
    $id_target = $item_target['id'];

    // Update item saat ini dengan urutan target
    $query_update_current = "UPDATE $tabel SET urutan = ? WHERE id = ?";
    $stmt_update_current = mysqli_prepare($conn, $query_update_current);
    mysqli_stmt_bind_param($stmt_update_current, "ii", $urutan_target, $id);
    mysqli_stmt_execute($stmt_update_current);

    // Update item target dengan urutan saat ini
    $query_update_target = "UPDATE $tabel SET urutan = ? WHERE id = ?";
    $stmt_update_target = mysqli_prepare($conn, $query_update_target);
    mysqli_stmt_bind_param($stmt_update_target, "ii", $urutan_current, $id_target);
    mysqli_stmt_execute($stmt_update_target);
}

// Redirect kembali ke halaman kelola yang sesuai
header("Location: ../kelola_" . $tabel . ".php");
exit();
?>