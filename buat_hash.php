<?php
// File ini hanya untuk membuat hash password baru.
// Setelah digunakan, file ini bisa dihapus demi keamanan.

// Tulis password yang Anda inginkan di sini
$password_baru = 'admin123'; 

// Proses hashing menggunakan algoritma default PHP Anda
$hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);

// Tampilkan hasilnya di layar
echo "<h2>Pembuat Hash Password Baru</h2>";
echo "Password Plaintext: " . htmlspecialchars($password_baru) . "<br><br>";
echo "COPY SEMUA TEKS HASH DI BAWAH INI:<br><br>";
echo "<strong style='background-color: #eee; padding: 5px; border: 1px solid #ccc;'>" . htmlspecialchars($hash_baru) . "</strong>";

?>