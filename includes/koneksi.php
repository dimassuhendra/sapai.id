<?php
/**
 * File untuk menghubungkan website ke database MySQL.
 */

// 1. Definisikan Kredensial Database
// Variabel-variabel ini digunakan untuk menyimpan detail koneksi.
$host = "localhost";    // Biasanya "localhost" jika database ada di server yang sama
$user = "root";         // Username default untuk XAMPP/Laragon
$pass = "";             // Password default untuk XAMPP/Laragon adalah kosong
$db   = "db_bimbel";     // Nama database yang telah kita buat

// 2. Buat Koneksi ke Database
// Menggunakan fungsi mysqli_connect() untuk membuat koneksi.
$conn = mysqli_connect($host, $user, $pass, $db);

// 3. Cek Koneksi
// Penting untuk memeriksa apakah koneksi berhasil atau tidak.
// Jika koneksi gagal, hentikan eksekusi skrip dan tampilkan pesan error.
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Jika skrip berlanjut melewati baris ini, artinya koneksi berhasil.
?>