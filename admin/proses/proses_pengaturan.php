<?php
session_start();
include '../../includes/koneksi.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Proses upload logo baru jika ada
    // Untuk logo, kita gunakan subfolder 'site'
    $_FILES['gambar'] = $_FILES['site_logo_new']; 
    $logo_baru = uploadGambar('site');
    
    // Siapkan data yang akan diupdate
    $settings_data = $_POST;

    // Tambahkan path logo baru ke data, atau gunakan yang lama
    if ($logo_baru) {
        $settings_data['site_logo'] = $logo_baru;
        // Hapus logo lama
        if ($_POST['site_logo_old'] && file_exists('../../' . $_POST['site_logo_old'])) {
            unlink('../../' . $_POST['site_logo_old']);
        }
    } else {
        $settings_data['site_logo'] = $_POST['site_logo_old'];
    }

    // Hapus data yang tidak perlu di-loop
    unset($settings_data['site_logo_new']);
    unset($settings_data['site_logo_old']);

    // Siapkan query update
    $query = "UPDATE site_settings SET setting_value = ? WHERE setting_name = ?";
    $stmt = mysqli_prepare($conn, $query);

    // Loop melalui setiap data dari form dan update ke database
    foreach ($settings_data as $key => $value) {
        mysqli_stmt_bind_param($stmt, "ss", $value, $key);
        mysqli_stmt_execute($stmt);
    }
    
    mysqli_stmt_close($stmt);
}

// Redirect kembali ke halaman pengaturan
header("Location: ../pengaturan.php");
exit();
?>