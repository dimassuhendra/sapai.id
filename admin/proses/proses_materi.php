<?php
session_start();
include '../../includes/koneksi.php';
include '../includes/functions.php';

$aksi = $_GET['aksi'] ?? $_POST['aksi'];

switch ($aksi) {
    // ================== TAMBAH DATA ==================
    case 'tambah':
        $judul_materi      = $_POST['judul_materi'];
        $deskripsi_singkat = $_POST['deskripsi_singkat'];
        $kategori          = $_POST['kategori'];
        $deskripsi         = $_POST['deskripsi'];
        $link_download     = $_POST['link_download'];

        // Dapatkan urutan terakhir dan tambahkan 1
        $query_max_urutan = "SELECT MAX(urutan) AS max_urutan FROM materi";
        $result_max = mysqli_query($conn, $query_max_urutan);
        $row_max = mysqli_fetch_assoc($result_max);
        $urutan_baru = $row_max['max_urutan'] + 1;

        // Pemanggilan fungsi disesuaikan dengan functions.php
        // 'materi' adalah subfolder untuk gambar, 'file' adalah subfolder untuk file
        $gambar_materi = uploadGambar('materi');
        $nama_file = uploadMateri('file');

        // Insert ke database
        $query = "INSERT INTO materi (urutan, judul_materi, deskripsi_singkat, nama_file, kategori, deskripsi, gambar_materi, link_download)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "isssssss", $urutan_baru, $judul_materi, $deskripsi_singkat, $nama_file, $kategori, $deskripsi, $gambar_materi, $link_download);
        mysqli_stmt_execute($stmt);

        break;

    // ================== EDIT DATA ==================
    case 'edit':
        $id                = $_POST['id'];
        $urutan            = $_POST['urutan'];
        $judul_materi      = $_POST['judul_materi'];
        $deskripsi_singkat = $_POST['deskripsi_singkat'];
        $kategori          = $_POST['kategori'];
        $deskripsi         = $_POST['deskripsi'];
        $link_download     = $_POST['link_download'];
        $file_lama         = $_POST['file_lama'];
        $gambar_lama       = $_POST['gambar_lama'];

        // Cek apakah ada file baru diupload
        $file_baru = uploadMateri('file');
        $nama_file = $file_baru ?: $file_lama;
        if ($file_baru && $file_lama && file_exists('../../' . $file_lama)) {
            unlink('../../' . $file_lama);
        }

        // Cek apakah ada gambar baru diupload
        $gambar_baru = uploadGambar('materi');
        $gambar_materi = $gambar_baru ?: $gambar_lama;
        if ($gambar_baru && $gambar_lama && file_exists('../../' . $gambar_lama)) {
            unlink('../../' . $gambar_lama);
        }

        $query = "UPDATE materi
                  SET urutan=?, judul_materi=?, deskripsi_singkat=?, nama_file=?, kategori=?, deskripsi=?, gambar_materi=?, link_download=?
                  WHERE id=?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "isssssssi", $urutan, $judul_materi, $deskripsi_singkat, $nama_file, $kategori, $deskripsi, $gambar_materi, $link_download, $id);
        mysqli_stmt_execute($stmt);

        break;

    // ================== HAPUS DATA ==================
    case 'hapus':
        $id = $_GET['id'];

        $query_select = "SELECT nama_file, gambar_materi FROM materi WHERE id = ?";
        $stmt_select = mysqli_prepare($conn, $query_select);
        mysqli_stmt_bind_param($stmt_select, "i", $id);
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);
        $row = mysqli_fetch_assoc($result);

        if ($row) {
            if ($row['nama_file'] && file_exists('../../' . $row['nama_file'])) {
                unlink('../../' . $row['nama_file']);
            }
            if ($row['gambar_materi'] && file_exists('../../' . $row['gambar_materi'])) {
                unlink('../../' . $row['gambar_materi']);
            }
        }

        $query_delete = "DELETE FROM materi WHERE id = ?";
        $stmt_delete = mysqli_prepare($conn, $query_delete);
        mysqli_stmt_bind_param($stmt_delete, "i", $id);
        mysqli_stmt_execute($stmt_delete);
        break;
}

header("Location: ../kelola_materi.php");
exit();
?>