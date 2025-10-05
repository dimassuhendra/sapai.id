<?php 
// Panggil header
include 'partials/header.php'; 

// Panggil sidebar
include 'partials/sidebar.php'; 

// --- LOGIKA UNTUK MENGAMBIL DATA RINGKASAN ---
// (Ini hanya contoh, butuh koneksi database untuk berfungsi)
 $jumlah_pendaftar = $conn->query("SELECT COUNT(*) FROM pendaftar")->fetch_row()[0];
$jumlah_program = $conn->query("SELECT COUNT(*) FROM program")->fetch_row()[0];
 $jumlah_materi = $conn->query("SELECT COUNT(*) FROM materi")->fetch_row()[0];

// Data dummy untuk tampilan
// $jumlah_pendaftar = 15;
// $jumlah_program = 9;
// $jumlah_materi = 25;
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Dashboard</h2>
        <p>Ringkasan data dan statistik website Anda.</p>
    </div>

    <div class="dashboard-cards">
        <div class="card">
            <div class="card-icon"><i class="fas fa-users"></i></div>
            <div class="card-info">
                <h4>Total Pendaftar</h4>
                <span><?php echo $jumlah_pendaftar; ?></span>
            </div>
        </div>
        <div class="card">
            <div class="card-icon"><i class="fas fa-book-open"></i></div>
            <div class="card-info">
                <h4>Jumlah Program</h4>
                <span><?php echo $jumlah_program; ?></span>
            </div>
        </div>
        <div class="card">
            <div class="card-icon"><i class="fas fa-file-alt"></i></div>
            <div class="card-info">
                <h4>Jumlah Materi</h4>
                <span><?php echo $jumlah_materi; ?></span>
            </div>
        </div>
    </div>

    <div class="content-block">
        <h3>Selamat Datang di Dashboard Admin!</h3>
        <p>Dari sini, Anda dapat mengelola seluruh konten yang tampil di halaman depan website. Gunakan menu di sebelah
            kiri untuk memulai.</p>
    </div>
</main>

<?php 
// Panggil footer
include 'partials/footer.php'; 
?>