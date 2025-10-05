<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot Interaktif - EduBot</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/mainStyle.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../assets/css/menuStyle.css?v=<?php echo time(); ?>">
</head>

<body>

    <?php include '../header.php'; ?>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h1>Chatbot Interaktif</h1>
                <p>Tanyakan apa saja tentang materi pelajaran, EduBot siap membantu Anda 24/7.</p>
                <div class="hero-buttons">
                    <a href="#chat-app-container" class="btn btn-primary">Mulai Sesi Chat</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="../assets/img/hero.gif" alt="Ilustrasi Chatbot Edukasi">
            </div>
        </section>

        <div class="page-container">
            <div class="chat-app-container" id="chat-app-container">
                <div class="chat-history-sidebar">
                    <div class="sidebar-header">
                        <h4>Riwayat Chat</h4>
                    </div>
                    <ul class="chat-history-list" id="chat-history-list">
                    </ul>
                </div>

                <div class="chat-container">
                    <div class="chat-header">
                        <div class="header-info">
                            <span class="status-indicator"></span>
                            EduBot
                        </div>
                        <button id="new-chat-btn" class="new-chat-button" aria-label="Buat Chat Baru">
                            <i class="fas fa-plus"></i> New Chat
                        </button>
                    </div>
                    <div class="chat-messages" id="chat-messages">
                    </div>
                    <form class="chat-input-form" id="chat-form">
                        <input type="text" id="message-input" placeholder="Ketik pesanmu di sini..." autocomplete="off">
                        <button type="submit" aria-label="Kirim Pesan"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="../assets/js/menu.js"></script>
</body>

</html>