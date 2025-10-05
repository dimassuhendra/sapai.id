<style>
/* CATATAN: Sangat disarankan untuk memindahkan semua kode CSS ini 
    ke dalam file mainStyle.css Anda agar lebih rapi.
    */

.site-footer {
    background-color: #3674B5;
    color: #EBF4FF;
    /* Warna teks putih kebiruan agar lebih lembut */
    padding: 4rem 2rem 0 2rem;
    font-family: var(--font-primary), sans-serif;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    padding-bottom: 3rem;
}

.footer-column h4 {
    font-family: var(--font-primary);
    font-weight: 600;
    font-size: 1.1rem;
    color: #fff;
    margin-bottom: 1.5rem;
    position: relative;
    padding-bottom: 0.5rem;
}

/* Garis bawah judul kolom */
.footer-column h4::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 40px;
    height: 2px;
    background-color: #00A4C6;
    /* Warna aksen teal */
}

.footer-column.about {
    display: flex;
    flex-direction: column;
}

.footer-column.about p {
    font-size: 0.9rem;
    line-height: 1.7;
    margin-top: 1rem;
    text-align: justify;
}

.footer-column.about .logo-footer {
    height: 40px;
    filter: brightness(0) invert(1);
    width: 50%;
}

.contact-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.contact-list li {
    margin-bottom: 1rem;
}

.contact-list a {
    color: #EBF4FF;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.95rem;
    transition: color 0.3s ease;
}

.contact-list a:hover {
    color: #fff;
}

.contact-list a i {
    font-size: 1.2rem;
    width: 20px;
    /* Agar ikon sejajar rapi */
    text-align: center;
}

.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
    padding: 1.5rem 0;
    font-size: 0.9rem;
}
</style>

<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-column about">
            <p>Platform pembelajaran interaktif untuk membantu siswa meraih prestasi dengan cara yang modern dan
                menyenangkan.</p>
        </div>

        <div class="footer-column contact">
            <h4>Hubungi Kami</h4>
            <ul class="contact-list">
                <li>
                    <a href="mailto:sapai.lpg@gmail.com>
                        <i class=" fas fa-envelope"></i>
                        sapai.lpg@gmail.com
                    </a>
                </li>
                <li>
                    <a href="https://instagram.com/privatsapai.id" target="_blank">
                        <i class="fab fa-instagram"></i>
                        @privatsapai.id
                    </a>
                </li>
                <li>
                    <a href="https://wa.me/6281366415914" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                        0813-6641-5914
                    </a>
                </li>
            </ul>
        </div>

        <div class="footer-column info">
            <h4>Info</h4>
            <ul class="contact-list">
                <li>
                    <a href="/#about">Tentang Fitur</a>
                </li>
                <li>
                    <a href="/#program">Program Kami</a>
                </li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        &copy; <?php echo date("Y"); ?> SAPAI.ID | Les Privat Lampung
    </div>
</footer>