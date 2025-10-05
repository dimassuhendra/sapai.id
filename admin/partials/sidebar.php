<aside class="admin-sidebar">
    <nav>
        <ul>
            <?php
            // Ambil nama file dari URL saat ini
            $current_page = basename($_SERVER['PHP_SELF']);
            ?>

            <li>
                <a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            <li>
                <a href="kelola_pendaftar.php"
                    class="<?php echo ($current_page == 'kelola_pendaftar.php') ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Data Pendaftar
                </a>
            </li>
            <li>
                <a href="kelola_program.php"
                    class="<?php echo ($current_page == 'kelola_program.php') ? 'active' : ''; ?>">
                    <i class="fas fa-book-open"></i> Kelola Program
                </a>
            </li>
            <li>
                <a href="kelola_galeri.php"
                    class="<?php echo ($current_page == 'kelola_galeri.php') ? 'active' : ''; ?>">
                    <i class="fas fa-images"></i> Kelola Galeri
                </a>
            </li>
            <li>
                <a href="kelola_materi.php"
                    class="<?php echo ($current_page == 'kelola_materi.php') ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i> Kelola Materi
                </a>
            </li>
            <li>
                <a href="kelola_fitur.php" class="<?php echo ($current_page == 'kelola_fitur.php') ? 'active' : ''; ?>">
                    <i class="fas fa-star"></i> Kelola Fitur
                </a>
            </li>
            <li>
                <a href="kelola_testimoni.php"
                    class="<?php echo ($current_page == 'kelola_testimoni.php') ? 'active' : ''; ?>">
                    <i class="fas fa-comment-dots"></i> Kelola Testimoni
                </a>
            </li>

            <li>
                <a href="pengaturan.php" class="<?php echo ($current_page == 'pengaturan.php') ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i> Pengaturan
                </a>
            </li>
        </ul>
    </nav>
</aside>