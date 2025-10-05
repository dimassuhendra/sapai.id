<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 

// Ambil semua data dari tabel site_settings
$query = "SELECT * FROM site_settings";
$result = mysqli_query($conn, $query);
$settings = [];
while ($row = mysqli_fetch_assoc($result)) {
    $settings[$row['setting_name']] = $row['setting_value'];
}
?>

<main class="admin-main">
    <div class="main-header">
        <h2>Pengaturan Website</h2>
        <p>Kelola informasi umum, konten halaman depan, dan footer.</p>
    </div>

    <div class="content-block">
        <form action="proses/proses_pengaturan.php" method="POST" enctype="multipart/form-data" class="data-form">

            <fieldset class="form-fieldset">
                <legend>Pengaturan Umum</legend>
                <div class="form-group">
                    <label for="site_title">Judul Website</label>
                    <input type="text" id="site_title" name="site_title" class="form-control"
                        value="<?php echo htmlspecialchars($settings['site_title'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Logo Saat Ini</label>
                    <img src="../<?php echo htmlspecialchars($settings['site_logo'] ?? ''); ?>" width="150"
                        class="mb-2">
                </div>
                <div class="form-group">
                    <label for="gambar">Ganti Logo (Opsional)</label>
                    <input type="file" id="gambar" name="site_logo_new" class="form-control">
                    <input type="hidden" name="site_logo_old"
                        value="<?php echo htmlspecialchars($settings['site_logo'] ?? ''); ?>">
                    <small>Biarkan kosong jika tidak ingin ganti. Rekomendasi format PNG transparan.</small>
                </div>
            </fieldset>

            <fieldset class="form-fieldset">
                <legend>Konten Hero Section (Halaman Depan)</legend>
                <div class="form-group">
                    <label for="hero_title">Judul Utama</label>
                    <input type="text" id="hero_title" name="hero_title" class="form-control"
                        value="<?php echo htmlspecialchars($settings['hero_title'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="hero_subtitle">Sub Judul</label>
                    <textarea id="hero_subtitle" name="hero_subtitle" class="form-control"
                        rows="3"><?php echo htmlspecialchars($settings['hero_subtitle'] ?? ''); ?></textarea>
                </div>
            </fieldset>

            <fieldset class="form-fieldset">
                <legend>Judul-Judul Seksi</legend>
                <div class="form-group">
                    <label for="program_section_title">Judul Seksi Program</label>
                    <input type="text" id="program_section_title" name="program_section_title" class="form-control"
                        value="<?php echo htmlspecialchars($settings['program_section_title'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="gallery_section_title">Judul Seksi Galeri</label>
                    <input type="text" id="gallery_section_title" name="gallery_section_title" class="form-control"
                        value="<?php echo htmlspecialchars($settings['gallery_section_title'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="testimonial_section_title">Judul Seksi Testimoni</label>
                    <input type="text" id="testimonial_section_title" name="testimonial_section_title"
                        class="form-control"
                        value="<?php echo htmlspecialchars($settings['testimonial_section_title'] ?? ''); ?>">
                </div>
            </fieldset>

            <fieldset class="form-fieldset">
                <legend>Informasi Footer</legend>
                <div class="form-group">
                    <label for="footer_address">Alamat</label>
                    <input type="text" id="footer_address" name="footer_address" class="form-control"
                        value="<?php echo htmlspecialchars($settings['footer_address'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="footer_phone">Telepon</label>
                    <input type="text" id="footer_phone" name="footer_phone" class="form-control"
                        value="<?php echo htmlspecialchars($settings['footer_phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="footer_email">Email</label>
                    <input type="email" id="footer_email" name="footer_email" class="form-control"
                        value="<?php echo htmlspecialchars($settings['footer_email'] ?? ''); ?>">
                </div>
            </fieldset>

            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
</main>

<?php 
include 'partials/footer.php'; 
?>