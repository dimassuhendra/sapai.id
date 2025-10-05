<?php
session_start();
include '../../includes/koneksi.php';
include '../includes/functions.php';

$aksi = $_GET['aksi'] ?? $_POST['aksi'];

switch ($aksi) {
    case 'tambah':
        $nama = $_POST['nama_pengguna'];
        $keterangan = $_POST['keterangan'];
        $isi = $_POST['isi_testimoni'];

        // ▼▼▼ KODE BARU: Dapatkan urutan terakhir dan tambahkan 1 ▼▼▼
        $query_max_urutan = "SELECT MAX(urutan) as max_urutan FROM program";
        $result_max = mysqli_query($conn, $query_max_urutan);
        $row_max = mysqli_fetch_assoc($result_max);
        $urutan_baru = $row_max['max_urutan'] + 1;
        // ▲▲▲ SELESAI KODE BARU ▲▲▲

        $gambar = uploadGambar('testimonials');
        if (!$gambar) {
            header("Location: ../tambah_testimoni.php");
            exit();
        }

        $query = "INSERT INTO testimoni (nama_pengguna, keterangan, isi_testimoni, foto_pengguna) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssss", $nama, $keterangan, $isi, $gambar);
        mysqli_stmt_execute($stmt);
        break;

    case 'edit':
        $id = $_POST['id'];
        $nama = $_POST['nama_pengguna'];
        $keterangan = $_POST['keterangan'];
        $isi = $_POST['isi_testimoni'];
        $gambar_lama = $_POST['gambar_lama'];

        $gambar_baru = uploadGambar('testimonials');
        $gambar = $gambar_baru ?: $gambar_lama;

        if ($gambar_baru && $gambar_lama && file_exists('../../' . $gambar_lama)) {
            unlink('../../' . $gambar_lama);
        }

        $query = "UPDATE testimoni SET nama_pengguna = ?, keterangan = ?, isi_testimoni = ?, foto_pengguna = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssi", $nama, $keterangan, $isi, $gambar, $id);
        mysqli_stmt_execute($stmt);
        break;

    case 'hapus':
        $id = $_GET['id'];

        $query_select = "SELECT foto_pengguna FROM testimoni WHERE id = ?";
        $stmt_select = mysqli_prepare($conn, $query_select);
        mysqli_stmt_bind_param($stmt_select, "i", $id);
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);
        $row = mysqli_fetch_assoc($result);

        if ($row && file_exists('../../' . $row['foto_pengguna'])) {
            unlink('../../' . $row['foto_pengguna']);
        }

        $query_delete = "DELETE FROM testimoni WHERE id = ?";
        $stmt_delete = mysqli_prepare($conn, $query_delete);
        mysqli_stmt_bind_param($stmt_delete, "i", $id);
        mysqli_stmt_execute($stmt_delete);
        break;
}

header("Location: ../kelola_testimoni.php");
exit();
?>