<?php
session_start();
include 'koneksi.php';

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['id_user']  = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role']     = $data['role'];

        if ($data['role'] === 'admin') {
            header("Location: admin_dasboard.php");
            exit;
        } else {
            header("Location: pelanggan_dasboard.php");
            exit;
        }
    } else {
        $error = "Username atau password tidak sesuai.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Arena Futsal & Badminton</title>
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
        .login-wrapper {
            width: 100%;
            max-width: 820px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(14, 116, 144, 0.12);
        }
        .brand-side {
            background: linear-gradient(160deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff;
            padding: 48px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-badge {
            display: inline-block;
            background: rgba(255,255,255,0.18);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.4px;
            width: fit-content;
        }
        .brand-side h1 {
            font-size: 28px;
            line-height: 1.25;
            margin: 20px 0 12px;
        }
        .brand-side p {
            font-size: 14px;
            color: #e0f2fe;
            line-height: 1.6;
            margin: 0;
        }
        .logo-box {
            margin-top: 32px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 14px;
            padding: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-box img {
            max-width: 150px;   /* Atur besar/kecil logo di sini */
            max-height: 150px;
            width: auto;
            height: auto;
            object-fit: contain;
         border-radius: 10px;
        }
        .demo-box {
            margin-top: 32px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 13px;
            line-height: 1.6;
        }
        .form-side {
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .form-side h2 {
            margin: 0 0 6px;
            font-size: 24px;
            color: #0f172a;
        }
        .subtitle {
            margin: 0 0 28px;
            font-size: 14px;
            color: #64748b;
        }
        .error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 18px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            background: #f8fafc;
            transition: all 0.2s ease;
        }
        input:focus {
            outline: none;
            border-color: #0284c7;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.12);
        }
        button {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.2s ease;
            box-shadow: 0 8px 20px rgba(2, 132, 199, 0.25);
        }
        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(2, 132, 199, 0.35);
        }
        @media (max-width: 720px) {
            .login-wrapper { grid-template-columns: 1fr; }
            .brand-side { padding: 32px 28px; }
            .form-side { padding: 32px 28px; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="brand-side">
            <div>
                <span class="brand-badge">Sistem Booking Online</span>
                <h1>Arena Futsal & Badminton</h1>
                <p>Kelola jadwal sewa, cek ketersediaan lapangan secara langsung, dan pantau status pembayaran dalam satu tempat.</p>
            </div>
            <div class="logo-box">
                <img src="logo.png.webp" alt="Logo Arena Futsal & Badminton">
            </div>
           <!--  <div class="demo-box">
                <strong>Akun Demo:</strong><br>
                Admin: <b>admin</b> / <b>admin123</b><br>
                Pelanggan: <b>damzz</b> / <b>user123</b>
            </div> -->
        </div>
        <div class="form-side">
            <h2>Selamat Datang</h2>
            <p class="subtitle">Silakan masuk menggunakan akun Anda.</p>

            <?php if ($error): ?>
                <div class="error"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>

                <button type="submit" name="login">Masuk ke Dashboard</button>
            </form>
            <p style="text-align:center; font-size:13.5px; color:#64748b; margin-top:18px;">
    Belum punya akun? <a href="register.php" style="color:#0284c7; font-weight:600; text-decoration:none;">Daftar di sini</a>
            </p>
        </div>
    </div>
</body>
</html>