<?php
// File ini berisi kumpulan fungsi yang bisa digunakan berulang kali

/**
 * Fungsi untuk mengunggah gambar.
 * @param string $subfolder Nama subfolder di dalam 'assets/img/' (contoh: 'programs' atau 'gallery')
 * @return string|null|false Path gambar jika berhasil, null jika tidak ada file, false jika error.
 */
function uploadGambar($subfolder) {
    if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] === 4) {
        return null; // Tidak ada file yang diunggah
    }

    $namaFile = $_FILES['gambar']['name'];
    $tmpName = $_FILES['gambar']['tmp_name'];
    $error = $_FILES['gambar']['error'];

    if ($error !== 0) {
        // Handle error upload
        return false;
    }

    $ekstensiGambarValid = ['jpg', 'jpeg', 'png', 'gif'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        return false; // Bukan gambar
    }

    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;
    $target_dir = "../../assets/img/" . $subfolder . "/";

    if (move_uploaded_file($tmpName, $target_dir . $namaFileBaru)) {
        return "assets/img/" . $subfolder . "/" . $namaFileBaru;
    } else {
        return false; // Gagal memindahkan file
    }
}

/** 
 * Fungsi untuk mengunggah file materi.
 * @param string $subfolder Nama subfolder di dalam 'assets/materi/' (contoh: 'materi_kuliah' atau 'dokumen')
 * @return string|null|false Path file jika berhasil, null jika tidak ada file, false jika error.
 */
function uploadMateri($subfolder) {
    if (!isset($_FILES['materi']) || $_FILES['materi']['error'] === 4) {
        return null; // Tidak ada file yang diunggah
    }

    $namaFile = $_FILES['materi']['name'];
    $tmpName = $_FILES['materi']['tmp_name'];
    $error = $_FILES['materi']['error'];
    $ukuranFile = $_FILES['materi']['size'];

    if ($error !== 0) {
        // Jika ada error pada upload
        return false;
    }

    // Batasi ukuran file maksimal 20MB (20 * 1024 * 1024 byte)
    $ukuranMaks = 20 * 1024 * 1024;
    if ($ukuranFile > $ukuranMaks) {
        return false; // File terlalu besar
    }

    // Daftar ekstensi file yang diperbolehkan
    $ekstensiValid = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip', 'rar'];
    $ekstensiFile = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensiFile, $ekstensiValid)) {
        return false; // Ekstensi file tidak diperbolehkan
    }

    // Buat nama file unik agar tidak bentrok
    $namaFileBaru = uniqid("materi_") . '.' . $ekstensiFile;
    $target_dir = "../../assets/materi/" . $subfolder . "/";

    // Pastikan folder tujuan ada, jika tidak maka buat foldernya
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Pindahkan file ke folder tujuan
    if (move_uploaded_file($tmpName, $target_dir . $namaFileBaru)) {
        return "assets/materi/" . $subfolder . "/" . $namaFileBaru;
    } else {
        return false; // Gagal memindahkan file
    }
}
?>