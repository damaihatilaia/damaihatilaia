<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: login.php");
    exit;
}

$id_user = (int)$_SESSION['id_user'];
$q_pel   = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_user='$id_user'");
$pel     = mysqli_fetch_assoc($q_pel);
$id_pelanggan = $pel['id_pelanggan'];

$pesan = "";

if (isset($_POST['buat_booking'])) {
    $id_lapangan  = (int)$_POST['id_lapangan'];
    $tanggal_main = mysqli_real_escape_string($conn, $_POST['tanggal_main']);
    $jam_mulai    = mysqli_real_escape_string($conn, $_POST['jam_mulai']);
    $jam_selesai  = mysqli_real_escape_string($conn, $_POST['jam_selesai']);
    $metode_bayar = mysqli_real_escape_string($conn, $_POST['metode_bayar']);

    $q_lap = mysqli_query($conn, "SELECT harga_per_jam FROM lapangan WHERE id_lapangan='$id_lapangan'");
    $lap   = mysqli_fetch_assoc($q_lap);
    $durasi = (strtotime($jam_selesai) - strtotime($jam_mulai)) / 3600;

    if ($durasi <= 0) {
        $pesan = "Error: Jam selesai harus lebih besar dari jam mulai!";
    } else {
        $total_harga = (int)($durasi * $lap['harga_per_jam']);
        mysqli_query($conn, "INSERT INTO booking (id_pelanggan, id_lapangan, tanggal_main, jam_mulai, jam_selesai, total_harga) 
                             VALUES ('$id_pelanggan', '$id_lapangan', '$tanggal_main', '$jam_mulai', '$jam_selesai', '$total_harga')");
        $id_booking_baru = mysqli_insert_id($conn);

        mysqli_query($conn, "INSERT INTO pembayaran (id_booking, metode_bayar, jumlah_bayar) 
                             VALUES ('$id_booking_baru', '$metode_bayar', '$total_harga')");
        $pesan = "Booking berhasil dibuat! Total biaya: Rp " . number_format($total_harga, 0, ',', '.');
    }
}

$lapangan_tersedia = mysqli_query($conn, "SELECT * FROM lapangan WHERE status_lapangan='Tersedia'");
$semua_lapangan    = mysqli_query($conn, "SELECT * FROM lapangan");
$riwayat_booking   = mysqli_query($conn, "
    SELECT b.*, l.nama_lapangan, pb.metode_bayar, pb.status_bayar
    FROM booking b
    JOIN lapangan l ON b.id_lapangan = l.id_lapangan
    LEFT JOIN pembayaran pb ON b.id_booking = pb.id_booking
    WHERE b.id_pelanggan = '$id_pelanggan'
    ORDER BY b.id_booking DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - Arena Futsal & Badminton</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { margin: 0; background: #f1f5f9; color: #1e293b; }
        .topbar {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #fff;
            padding: 18px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 16px rgba(2, 132, 199, 0.2);
        }
        .topbar h2 { margin: 0; font-size: 20px; }
        .topbar small { color: #e0f2fe; font-size: 13px; }
        .logout {
            text-decoration: none;
            background: rgba(255,255,255,0.18);
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }
        .logout:hover { background: rgba(239, 68, 68, 0.9); }
        .container { max-width: 1080px; margin: 28px auto; padding: 0 20px 40px; }
        .alert {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
            border: 1px solid #e2e8f0;
        }
        .card h3 { margin: 0 0 16px; font-size: 17px; color: #0f172a; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 14px;
            align-items: end;
        }
        label { display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px; }
        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13.5px;
            background: #f8fafc;
        }
        input:focus, select:focus { outline: none; border-color: #0284c7; background: #fff; }
        .btn-book {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #fff;
            border: none;
            padding: 11px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13.5px;
            box-shadow: 0 6px 14px rgba(2, 132, 199, 0.25);
        }
        .btn-book:hover { transform: translateY(-1px); }
        .court-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }
        .court-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
            background: #f8fafc;
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }
        .court-card:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06); background: #fff; }
        .court-card h4 { margin: 8px 0 4px; font-size: 16px; color: #0f172a; }
        .court-meta { font-size: 13px; color: #64748b; margin-bottom: 10px; }
        .court-price { font-size: 16px; font-weight: 700; color: #0284c7; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
        }
        .badge-ok { background: #dcfce7; color: #166534; }
        .badge-warn { background: #fef3c7; color: #92400e; }
        .badge-info { background: #e0f2fe; color: #075985; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 13.5px; }
        th { text-align: left; padding: 12px; background: #f0f9ff; color: #0369a1; border-bottom: 2px solid #bae6fd; }
        td { padding: 12px; border-bottom: 1px solid #f1f5f9; }
    </style>
</head>
<body>
    <div class="topbar">
        <div>
            <h2>Halo, <?= htmlspecialchars($pel['nama_pelanggan']); ?>!</h2>
            <small>Pilih lapangan favoritmu dan lakukan booking dengan cepat</small>
        </div>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="container">
        <?php if ($pesan): ?>
            <div class="alert"><?= $pesan; ?></div>
        <?php endif; ?>

        <div class="card">
            <h3>Buat Booking Baru</h3>
            <form method="POST" class="form-grid">
                <div>
                    <label>Pilih Lapangan</label>
                    <select name="id_lapangan" required>
                        <?php while ($lt = mysqli_fetch_assoc($lapangan_tersedia)): ?>
                            <option value="<?= $lt['id_lapangan']; ?>">
                                <?= htmlspecialchars($lt['nama_lapangan']); ?> (Rp <?= number_format($lt['harga_per_jam'],0,',','.'); ?>/jam)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label>Tanggal Main</label>
                    <input type="date" name="tanggal_main" required>
                </div>
                <div>
                    <label>Jam Mulai</label>
                    <input type="time" name="jam_mulai" required>
                </div>
                <div>
                    <label>Jam Selesai</label>
                    <input type="time" name="jam_selesai" required>
                </div>
                <div>
                    <label>Metode Bayar</label>
                    <select name="metode_bayar" required>
                        <option value="Cash / Di Tempat">Cash / Di Tempat</option>
                        <option value="Transfer">Transfer</option>
                    </select>
                </div>
                <button type="submit" name="buat_booking" class="btn-book">Booking Sekarang</button>
            </form>
        </div>

        <div class="card">
            <h3>Daftar & Status Lapangan</h3>
            <div class="court-grid">
                <?php while ($sl = mysqli_fetch_assoc($semua_lapangan)): ?>
                <div class="court-card">
                    <span class="badge <?= $sl['status_lapangan'] === 'Tersedia' ? 'badge-ok' : 'badge-warn'; ?>">
                        <?= $sl['status_lapangan']; ?>
                    </span>
                    <h4><?= htmlspecialchars($sl['nama_lapangan']); ?></h4>
                    <div class="court-meta"><?= htmlspecialchars($sl['jenis_olahraga']); ?> • <?= htmlspecialchars($sl['jenis_lantai']); ?></div>
                    <div class="court-price">Rp <?= number_format($sl['harga_per_jam'], 0, ',', '.'); ?> <small style="font-weight:400;color:#64748b;">/ jam</small></div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="card">
            <h3>Riwayat Booking Saya</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Total</th>
                            <th>Status Booking</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($riwayat_booking) === 0): ?>
                            <tr><td colspan="6" style="text-align:center;color:#64748b;padding:24px;">Belum ada riwayat booking.</td></tr>
                        <?php endif; ?>
                        <?php while ($rb = mysqli_fetch_assoc($riwayat_booking)): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($rb['nama_lapangan']); ?></strong></td>
                            <td><?= $rb['tanggal_main']; ?></td>
                            <td><?= substr($rb['jam_mulai'],0,5); ?> - <?= substr($rb['jam_selesai'],0,5); ?></td>
                            <td>Rp <?= number_format($rb['total_harga'], 0, ',', '.'); ?></td>
                            <td><span class="badge badge-info"><?= $rb['status_booking']; ?></span></td>
                            <td><?= $rb['status_bayar']; ?> (<?= $rb['metode_bayar']; ?>)</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>