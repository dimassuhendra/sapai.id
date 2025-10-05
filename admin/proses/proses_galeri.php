<?php
session_start();
include '../../includes/koneksi.php';
include '../includes/functions.php';

$aksi = $_GET['aksi'] ?? $_POST['aksi'];

switch ($aksi) {
    case 'tambah':
        $judul = $_POST['judul'];
        $deskripsi = $_POST['deskripsi_singkat'];

        // ▼▼▼ KODE BARU: Dapatkan urutan terakhir dan tambahkan 1 ▼▼▼
        $query_max_urutan = "SELECT MAX(urutan) as max_urutan FROM program";
        $result_max = mysqli_query($conn, $query_max_urutan);
        $row_max = mysqli_fetch_assoc($result_max);
        $urutan_baru = $row_max['max_urutan'] + 1;
        // ▲▲▲ SELESAI KODE BARU ▲▲▲

        $gambar = uploadGambar('gallery');
        if (!$gambar) {
            header("Location: ../tambah_galeri.php");
            exit();
        }

        $query = "INSERT INTO galeri (path_gambar, judul, deskripsi_singkat) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sss", $gambar, $judul, $deskripsi);
        mysqli_stmt_execute($stmt);
        break;

    case 'edit':
        $id = $_POST['id'];
        $judul = $_POST['judul'];
        $deskripsi = $_POST['deskripsi_singkat'];
        $gambar_lama = $_POST['gambar_lama'];

        $gambar_baru = uploadGambar('gallery');
        $gambar = $gambar_baru ?: $gambar_lama;

        if ($gambar_baru && $gambar_lama && file_exists('../../' . $gambar_lama)) {
            unlink('../../' . $gambar_lama);
        }

        $query = "UPDATE galeri SET judul = ?, deskripsi_singkat = ?, path_gambar = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssi", $judul, $deskripsi, $gambar, $id);
        mysqli_stmt_execute($stmt);
        break;

    case 'hapus':
        $id = $_GET['id'];

        $query_select = "SELECT path_gambar FROM galeri WHERE id = ?";
        $stmt_select = mysqli_prepare($conn, $query_select);
        mysqli_stmt_bind_param($stmt_select, "i", $id);
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);
        $row = mysqli_fetch_assoc($result);

        if ($row && file_exists('../../' . $row['path_gambar'])) {
            unlink('../../' . $row['path_gambar']);
        }

        $query_delete = "DELETE FROM galeri WHERE id = ?";
        $stmt_delete = mysqli_prepare($conn, $query_delete);
        mysqli_stmt_bind_param($stmt_delete, "i", $id);
        mysqli_stmt_execute($stmt_delete);
        break;
}

header("Location: ../kelola_galeri.php");
exit();
?>