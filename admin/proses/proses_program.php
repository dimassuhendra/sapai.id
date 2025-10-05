<?php
session_start();
include '../../includes/koneksi.php';
// Pastikan file functions.php ada di admin/includes/
include '../includes/functions.php';

// Cek aksi dari GET (untuk hapus) atau POST (untuk tambah/edit)
$aksi = $_GET['aksi'] ?? $_POST['aksi'];

switch ($aksi) {
    case 'tambah':
        // Ambil semua data dari form tambah
        $nama_program = $_POST['nama_program'];
        $tagline = $_POST['tagline'];
        $deskripsi_singkat = $_POST['deskripsi_singkat'];
        $deskripsi_panjang = $_POST['deskripsi_panjang'];
        $harga = $_POST['harga'];
        $list_materi = $_POST['list_materi'];
        $list_target = $_POST['list_target'];

        // ▼▼▼ KODE BARU: Dapatkan urutan terakhir dan tambahkan 1 ▼▼▼
        $query_max_urutan = "SELECT MAX(urutan) as max_urutan FROM program";
        $result_max = mysqli_query($conn, $query_max_urutan);
        $row_max = mysqli_fetch_assoc($result_max);
        $urutan_baru = $row_max['max_urutan'] + 1;
        // ▲▲▲ SELESAI KODE BARU ▲▲▲

        // Unggah gambar
        $gambar = uploadGambar('programs');
        if (!$gambar) {
            // Jika tidak ada gambar atau upload error
            // Sebaiknya tambahkan pesan error di session untuk ditampilkan di form
            // $_SESSION['error_message'] = "Upload gambar gagal atau tidak ada gambar yang dipilih.";
            header("Location: ../tambah_program.php");
            exit();
        }

        // Query INSERT dengan semua kolom baru
        $query = "INSERT INTO program (urutan, nama_program, tagline, deskripsi_singkat, deskripsi_panjang, gambar, harga, list_materi, list_target) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        // Tambahkan 'i' untuk tipe data integer di awal dan variabel $urutan_baru
        mysqli_stmt_bind_param($stmt, "isssssisss", $urutan_baru, $nama_program, $tagline, $deskripsi_singkat, $deskripsi_panjang, $gambar, $harga, $list_materi, $list_target);
        mysqli_stmt_execute($stmt);
        break;

    case 'edit':
        // Ambil semua data dari form edit
        $id = $_POST['id'];
        $nama_program = $_POST['nama_program'];
        $tagline = $_POST['tagline'];
        $deskripsi_singkat = $_POST['deskripsi_singkat'];
        $deskripsi_panjang = $_POST['deskripsi_panjang'];
        $harga = $_POST['harga'];
        $list_materi = $_POST['list_materi'];
        $list_target = $_POST['list_target'];
        $gambar_lama = $_POST['gambar_lama'];

        // Cek apakah ada gambar baru yang diunggah
        $gambar_baru = uploadGambar('programs');
        $gambar = $gambar_baru ?: $gambar_lama; // Jika tidak ada gambar baru, pakai path gambar yang lama

        // Hapus file gambar lama jika ada gambar baru yang berhasil diunggah
        if ($gambar_baru && $gambar_lama) {
            if (file_exists('../../' . $gambar_lama)) {
                unlink('../../' . $gambar_lama);
            }
        }

        // Query UPDATE dengan semua kolom baru
        $query = "UPDATE program SET nama_program = ?, tagline = ?, deskripsi_singkat = ?, deskripsi_panjang = ?, gambar = ?, harga = ?, list_materi = ?, list_target = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        // Sesuaikan tipe data: s = string, i = integer
        mysqli_stmt_bind_param($stmt, "sssssissi", $nama_program, $tagline, $deskripsi_singkat, $deskripsi_panjang, $gambar, $harga, $list_materi, $list_target, $id);
        mysqli_stmt_execute($stmt);
        break;

    case 'hapus':
        $id = $_GET['id'];

        // Ambil path gambar untuk dihapus dari server
        $query_select = "SELECT gambar FROM program WHERE id = ?";
        $stmt_select = mysqli_prepare($conn, $query_select);
        mysqli_stmt_bind_param($stmt_select, "i", $id);
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);
        $row = mysqli_fetch_assoc($result);

        // Hapus file gambar dari folder jika ada
        if ($row && file_exists('../../' . $row['gambar'])) {
            unlink('../../' . $row['gambar']);
        }

        // Hapus data dari database
        $query_delete = "DELETE FROM program WHERE id = ?";
        $stmt_delete = mysqli_prepare($conn, $query_delete);
        mysqli_stmt_bind_param($stmt_delete, "i", $id);
        mysqli_stmt_execute($stmt_delete);
        break;
}

// Redirect kembali ke halaman utama kelola program
header("Location: ../kelola_program.php");
exit();
?>