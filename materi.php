<?php
// Koneksi ke database
include 'includes/koneksi.php';

// Ambil kategori dari parameter URL (jika ada)
$kategori_filter = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';

// Bangun query SQL berdasarkan filter
$sql = "SELECT * FROM materi";
if (!empty($kategori_filter)) {
    $sql .= " WHERE kategori = '$kategori_filter'";
}
$sql .= " ORDER BY urutan ASC";

$result = mysqli_query($conn, $sql);
$materi_list = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Ambil daftar kategori unik dari database untuk tombol filter
$kategori_query = mysqli_query($conn, "SELECT DISTINCT kategori FROM materi ORDER BY kategori ASC");
$kategori_list = mysqli_fetch_all($kategori_query, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul & Materi - EduBot</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/mainStyle.css?v=<?php echo time(); ?>">
    <style>
    .materi-section {
        padding: 80px 0;
    }

    .materi-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .filter-buttons {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-bottom: 3rem;
        flex-wrap: wrap;
    }

    .filter-buttons .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #374151;
        background-color: #f3f4f6;
        border: 1px solid #e5e7eb;
    }

    .filter-buttons .btn.active {
        background-color: var(--primary-color);
        color: #fff;
        border-color: var(--primary-color);
        box-shadow: 4px 6px rgba(54, 116, 181, 0.2);
    }

    .materi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        justify-items: center;
    }

    .materi-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        border: 2px solid #e5e7eb;
        transition: border-color 0.3s ease;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        width: 320px;
        height: 420px;
    }

    .materi-card:hover {
        border-color: var(--primary-color);
    }

    .materi-card .kategori-tag {
        background-color: var(--primary-color);
        color: #fff;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        display: inline-block;
        margin-top: -15px;
        position: relative;
        z-index: 2;
    }

    .materi-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .materi-card-content {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        text-align: left;
    }

    .materi-card-content h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-top: 0;
        margin-bottom: 0.5rem;
        color: #111827;
    }

    .materi-card-content p {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
    }

    .no-materi {
        text-align: center;
        padding: 2rem;
        color: #6b7280;
        font-size: 1.1rem;
    }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <!-- Materi Header dengan Gelombang -->
    <div class="materi-header-new">
        <div class="container">
            <div class="header-content">
                <h1 class="materi-title">Modul & Materi Unggulan</h1>
                <p class="materi-description">Temukan berbagai modul dan materi belajar berkualitas dari semua jenjang.
                </p>
            </div>
        </div>

        <!-- Gelombang -->
        <div class="wave-divider">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"
                    class="shape-fill"></path>
            </svg>
        </div>
    </div>

    <main class="materi-section">
        <div class="container">
            <div class="filter-buttons">
                <a href="materi.php" class="btn <?php echo empty($kategori_filter) ? 'active' : ''; ?>">Semua</a>
                <?php foreach ($kategori_list as $kategori) : ?>
                <a href="materi.php?kategori=<?php echo urlencode($kategori['kategori']); ?>"
                    class="btn <?php echo ($kategori_filter == $kategori['kategori']) ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars(strtoupper($kategori['kategori'])); ?>
                </a>
                <?php endforeach; ?>
            </div>

            <div class="materi-grid">
                <?php if ($materi_list) : ?>
                <?php foreach ($materi_list as $materi) : ?>
                <a href="baca_materi.php?id=<?php echo htmlspecialchars($materi['id']); ?>" class="materi-card">
                    <img src="<?php echo htmlspecialchars($materi['gambar_materi']); ?>"
                        alt="<?php echo htmlspecialchars($materi['judul_materi']); ?>">
                    <div class="materi-card-content">
                        <h3><?php echo htmlspecialchars($materi['judul_materi']); ?></h3>
                        <p><?php echo htmlspecialchars($materi['deskripsi_singkat']); ?></p>
                    </div>
                </a>
                <?php endforeach; ?>
                <?php else : ?>
                <div class="no-materi">
                    <p>Belum ada materi yang tersedia untuk kategori ini.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>