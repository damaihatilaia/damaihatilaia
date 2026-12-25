<?php
session_start();
include 'koneksi.php';

$error = "";
$sukses = "";

if (isset($_POST['register'])) {
    $nama_pelanggan = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $no_hp          = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $username       = mysqli_real_escape_string($conn, $_POST['username']);
    $password       = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek apakah username sudah dipakai
    $cek = mysqli_query($conn, "SELECT id_user FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan, silakan pilih username lain.";
    } else {
        // 1. Simpan ke tabel users (otomatis role = 'pelanggan')
        $insert_user = mysqli_query($conn, "INSERT INTO users (username, password, role) 
                                            VALUES ('$username', '$password', 'pelanggan')");
        if ($insert_user) {
            $id_user_baru = mysqli_insert_id($conn);

            // 2. Simpan ke tabel pelanggan
            mysqli_query($conn, "INSERT INTO pelanggan (id_user, nama_pelanggan, no_hp) 
                                 VALUES ('$id_user_baru', '$nama_pelanggan', '$no_hp')");

            $sukses = "Akun berhasil dibuat! Silakan login untuk mulai booking.";
        } else {
            $error = "Gagal mendaftar, silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Arena Futsal & Badminton</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e0f2fe 0%, #f8fafc 50%, #bae6fd 100%);
            padding: 20px;
        }
        .reg-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }
        .reg-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 10px;
            background: #f0f9ff;
            padding: 5px;
            border: 1px solid #bae6fd;
        }
        .reg-header h2 {
            margin: 0 0 4px;
        }
        .reg-header .subtitle {
            margin: 0;
        }
        .register-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 20px;
            padding: 40px 36px;
            box-shadow: 0 20px 50px rgba(14, 116, 144, 0.12);
        }
        h2 { margin: 0 0 6px; font-size: 24px; color: #0f172a; }
        .subtitle { margin: 0 0 24px; font-size: 14px; color: #64748b; }
        .error {
            background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;
            padding: 10px 14px; border-radius: 10px; font-size: 13px; margin-bottom: 16px;
        }
        .sukses {
            background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;
            padding: 10px 14px; border-radius: 10px; font-size: 13px; margin-bottom: 16px;
        }
        label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        input {
            width: 100%; padding: 11px 14px; margin-bottom: 16px;
            border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 14px; background: #f8fafc;
            transition: all 0.2s ease;
        }
        input:focus { outline: none; border-color: #0284c7; background: #fff; box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.12); }
        button {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #fff; border: none; border-radius: 10px; font-size: 15px; font-weight: 600;
            cursor: pointer; box-shadow: 0 8px 20px rgba(2, 132, 199, 0.25);
        }
        button:hover { transform: translateY(-1px); }
        .footer-link { text-align: center; margin-top: 18px; font-size: 13.5px; color: #64748b; }
        .footer-link a { color: #0284c7; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="reg-header">
    <img src="logo.png.webp" alt="Logo" class="reg-logo">
    <div>
        <h2>Daftar Akun Baru</h2>
        <p class="subtitle">Buat akun pelanggan untuk mulai booking lapangan online.</p>
        </div>
    </div>
        <p class="subtitle">Buat akun pelanggan untuk mulai booking lapangan online.</p>

        <?php if ($error): ?>
            <div class="error"><?= $error; ?></div>
        <?php endif; ?>

        <?php if ($sukses): ?>
            <div class="sukses"><?= $sukses; ?> <a href="login.php" style="color:#065f46;font-weight:700;">Masuk sekarang</a></div>
        <?php endif; ?>

        <form method="POST">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_pelanggan" placeholder="Masukkan nama lengkap" required>

            <label>Nomor HP / WhatsApp</label>
            <input type="text" name="no_hp" placeholder="Contoh: 081234567890" required>

            <label>Username</label>
            <input type="text" name="username" placeholder="Buat username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Buat password" required>

            <button type="submit" name="register">Daftar Sekarang</button>
        </form>

        <div class="footer-link">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>
</body>
</html>