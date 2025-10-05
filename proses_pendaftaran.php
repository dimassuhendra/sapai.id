<?php
include 'includes/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/mainStyle.css?v=<?php echo time(); ?>">
    <style>
    .auth-page {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background: #f4f7fc;
        padding: 2rem;
        box-sizing: border-box;
    }

    .auth-form-container {
        width: 100%;
        max-width: 450px;
        padding: 2.5rem;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .auth-form-container h2 {
        font-family: 'Playfair Display', serif;
        color: #3674B5;
        margin-bottom: 1.5rem;
        font-size: 2.5rem;
    }

    .auth-form-container p {
        margin-bottom: 1rem;
        color: #666;
        font-size: 1rem;
    }

    .auth-form-container p strong {
        color: #333;
    }

    .btn-link {
        display: inline-block;
        margin-top: 2rem;
        padding: 1rem 2rem;
        background: #3674B5;
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        transition: background 0.3s ease;
    }

    .btn-link:hover {
        background: #2b5a8c;
    }
    </style>
</head>

<body>
    <main class="auth-page">
        <div class="auth-form-container">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id_program = mysqli_real_escape_string($conn, $_POST['program_dipilih']);
                $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
                $email = mysqli_real_escape_string($conn, $_POST['email']);
                $no_whatsapp = mysqli_real_escape_string($conn, $_POST['no_whatsapp']);

                $program_query = mysqli_query($conn, "SELECT nama_program, harga FROM program WHERE id = '$id_program'");
                if (mysqli_num_rows($program_query) == 0) {
                    die("Error: Program tidak ditemukan.");
                }
                $program_data = mysqli_fetch_assoc($program_query);
                $nama_program = $program_data['nama_program'];
                $harga = $program_data['harga'];
                
                $initials = strtoupper(substr(preg_replace('/\s+/', '', $nama_program), 0, 2));
                $count_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pendaftar WHERE id_program = '$id_program'");
                $count_result = mysqli_fetch_assoc($count_query);
                $count = $count_result['total'] + 1;
                $nomor_urut = sprintf('%04d', $count);
                $nomor_pendaftaran = $initials . '-' . $nomor_urut;

                $sql = "INSERT INTO pendaftar (nomor_pendaftaran, id_program, nama_lengkap, email, no_whatsapp, harga_saat_pendaftaran) 
                        VALUES ('$nomor_pendaftaran', '$id_program', '$nama_lengkap', '$email', '$no_whatsapp', '$harga')";

                if (mysqli_query($conn, $sql)) {
                    echo "<h2>Pendaftaran Berhasil!</h2>";
                    echo "<p>Nomor Pendaftaran Anda: <br><strong>" . htmlspecialchars($nomor_pendaftaran) . "</strong></p>";
                    echo "<p>Program yang Anda pilih: <br><strong>" . htmlspecialchars($nama_program) . "</strong></p>";
                    echo "<p>Harga Program: <br><strong>Rp " . number_format($harga, 0, ',', '.') . "</strong></p>";
                    echo "<p>Informasi detail dan pembayaran akan dikirimkan ke email atau WhatsApp Anda. Silakan cek secara berkala.</p>";
                    echo "<a href='index.php' class='btn-link'>Kembali ke Beranda</a>";
                } else {
                    echo "<h2>Pendaftaran Gagal</h2>";
                    echo "<p>Terjadi kesalahan saat menyimpan data. Silakan coba lagi.</p>";
                    echo "<a href='daftar.php' class='btn-link'>Kembali ke Form</a>";
                }

                mysqli_close($conn);
            } else {
                header("Location: daftar.php");
                exit();
            }
            ?>
        </div>
    </main>
</body>

</html>