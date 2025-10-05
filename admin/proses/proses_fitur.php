<?php
session_start();
include '../../includes/koneksi.php';
// Panggil file functions.php yang sudah kita perbarui
include '../includes/functions.php';

// Cek aksi, saat ini hanya ada 'edit'
$aksi = $_POST['aksi'] ?? '';

if ($aksi == 'edit') {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $link_url = $_POST['link_url'];
    $gambar_lama = $_POST['gambar_lama'];

    // ▼▼▼ KODE BARU: Dapatkan urutan terakhir dan tambahkan 1 ▼▼▼
    $query_max_urutan = "SELECT MAX(urutan) as max_urutan FROM program";
    $result_max = mysqli_query($conn, $query_max_urutan);
    $row_max = mysqli_fetch_assoc($result_max);
    $urutan_baru = $row_max['max_urutan'] + 1;
    // ▲▲▲ SELESAI KODE BARU ▲▲▲

    // Cek apakah ada ikon baru yang diunggah
    $gambar_baru = uploadGambar('icons'); // Simpan di folder 'icons'
    $ikon = $gambar_baru ?: $gambar_lama; // Jika tidak ada gambar baru, pakai path gambar yang lama

    // Hapus file ikon lama jika ada ikon baru yang berhasil diunggah
    if ($gambar_baru && $gambar_lama && file_exists('../../' . $gambar_lama)) {
        unlink('../../' . $gambar_lama);
    }

    // Query UPDATE
    $query = "UPDATE fitur SET judul = ?, deskripsi = ?, link_url = ?, ikon = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssssi", $judul, $deskripsi, $link_url, $ikon, $id);
    mysqli_stmt_execute($stmt);
}

// Redirect kembali ke halaman utama kelola fitur
header("Location: ../kelola_fitur.php");
exit();
?>