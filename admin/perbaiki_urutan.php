<?php
// Skrip ini hanya untuk dijalankan satu kali untuk memperbaiki nomor urutan.
// Setelah dijalankan, file ini bisa dihapus.
include '../includes/koneksi.php';

echo "<h1>Memperbaiki Nomor Urutan...</h1>";

// Daftar semua tabel yang memiliki kolom 'urutan'
$daftar_tabel = ['program', 'galeri', 'materi', 'testimoni', 'fitur'];

foreach ($daftar_tabel as $tabel) {
    echo "<h2>Memproses tabel: `$tabel`...</h2>";
    
    // Ambil semua data dari tabel, diurutkan berdasarkan ID
    $query = "SELECT id FROM `$tabel` ORDER BY id ASC";
    $result = mysqli_query($conn, $query);
    
    $urutan_baru = 1;
    // Loop melalui setiap baris dan berikan nomor urutan baru
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        $update_query = "UPDATE `$tabel` SET urutan = $urutan_baru WHERE id = $id";
        
        if (mysqli_query($conn, $update_query)) {
            echo "ID #$id diberi urutan baru #$urutan_baru<br>";
        } else {
            echo "Gagal memperbarui ID #$id<br>";
        }
        $urutan_baru++;
    }
    echo "<p style='color:green;'>Selesai memproses tabel `$tabel`.</p><hr>";
}

echo "<h2>PROSES PERBAIKAN SELESAI.</h2>";
echo "<p>Anda sekarang bisa kembali ke halaman admin dan mencoba lagi. File ini sudah boleh dihapus.</p>";
echo "<a href='index.php'>Kembali ke Dashboard</a>";

?>