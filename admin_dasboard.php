<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['tambah_lapangan'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_lapangan']);
    $jenis  = mysqli_real_escape_string($conn, $_POST['jenis_olahraga']);
    $lantai = mysqli_real_escape_string($conn, $_POST['jenis_lantai']);
    $harga  = (int)$_POST['harga_per_jam'];

    mysqli_query($conn, "INSERT INTO lapangan (nama_lapangan, jenis_olahraga, jenis_lantai, harga_per_jam) 
                         VALUES ('$nama', '$jenis', '$lantai', '$harga')");
    $pesan = "Lapangan baru berhasil ditambahkan.";
}

if (isset($_POST['update_lapangan'])) {
    $id     = (int)$_POST['id_lapangan'];
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_lapangan']);
    $harga  = (int)$_POST['harga_per_jam'];
    $status = mysqli_real_escape_string($conn, $_POST['status_lapangan']);

    mysqli_query($conn, "UPDATE lapangan SET nama_lapangan='$nama', harga_per_jam='$harga', status_lapangan='$status' WHERE id_lapangan='$id'");
    $pesan = "Data dan status lapangan berhasil diperbarui.";
}

if (isset($_POST['update_booking'])) {
    $id_booking     = (int)$_POST['id_booking'];
    $status_booking = mysqli_real_escape_string($conn, $_POST['status_booking']);
    $status_bayar   = mysqli_real_escape_string($conn, $_POST['status_bayar']);

    mysqli_query($conn, "UPDATE booking SET status_booking='$status_booking' WHERE id_booking='$id_booking'");
    mysqli_query($conn, "UPDATE pembayaran SET status_bayar='$status_bayar' WHERE id_booking='$id_booking'");
    $pesan = "Status booking dan pembayaran berhasil diperbarui.";
}

// Hapus dari tampilan Dashboard Admin saja (riwayat di pelanggan tetap aman)
if (isset($_POST['hapus_booking'])) {
    $id_booking = (int)$_POST['id_booking'];
    mysqli_query($conn, "UPDATE booking SET tampil_admin = 0 WHERE id_booking='$id_booking'");
    $pesan = "Booking dihapus dari daftar admin (riwayat pelanggan tetap tersimpan).";
}

$jml_lapangan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM lapangan"))['total'];
$jml_tersedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM lapangan WHERE status_lapangan='Tersedia'"))['total'];
$jml_booking  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking WHERE tampil_admin = 1"))['total'];

$data_lapangan = mysqli_query($conn, "SELECT * FROM lapangan ORDER BY id_lapangan ASC");
$data_booking  = mysqli_query($conn, "
    SELECT b.*, p.nama_pelanggan, l.nama_lapangan, pb.metode_bayar, pb.status_bayar
    FROM booking b
    JOIN pelanggan p ON b.id_pelanggan = p.id_pelanggan
    JOIN lapangan l ON b.id_lapangan = l.id_lapangan
    LEFT JOIN pembayaran pb ON b.id_booking = pb.id_booking
    WHERE b.tampil_admin = 1
    ORDER BY b.id_booking DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Arena Futsal & Badminton</title>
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
        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .topbar-logo {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: rgba(255, 255, 255, 0.92);
            border-radius: 10px;
            padding: 4px;
        }
        .topbar h2 { margin: 0; font-size: 20px; font-weight: 700; }
        .topbar small { color: #e0f2fe; font-size: 13px; }
        .logout {
            text-decoration: none;
            background: rgba(255,255,255,0.18);
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.2s;
        }
        .logout:hover { background: rgba(239, 68, 68, 0.9); }
        .container { max-width: 1120px; margin: 28px auto; padding: 0 20px 40px; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #fff;
            padding: 20px 22px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
            border: 1px solid #e2e8f0;
        }
        .stat-card span { font-size: 13px; color: #64748b; font-weight: 500; }
        .stat-card h3 { margin: 6px 0 0; font-size: 28px; color: #0284c7; }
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
        .form-inline {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1.2fr 1fr auto;
            gap: 12px;
        }
        input, select {
            padding: 9px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13px;
            background: #f8fafc;
            width: 100%;
            transition: border-color 0.2s;
        }
        input:focus, select:focus { outline: none; border-color: #0284c7; background: #fff; }
        .btn-primary {
            background: #0284c7;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: background 0.2s;
        }
        .btn-primary:hover { background: #0369a1; }
        .btn-save {
            background: #10b981;
            color: #fff;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: background 0.2s;
        }
        .btn-save:hover { background: #059669; }
        .btn-delete {
            background: #ef4444;
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: background 0.2s;
        }
        .btn-delete:hover { background: #dc2626; }
        .action-group {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 13.5px; }
        th {
            text-align: left;
            padding: 12px;
            background: #f0f9ff;
            color: #0369a1;
            font-weight: 600;
            border-bottom: 2px solid #bae6fd;
        }
        td { padding: 12px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tr:hover td { background: #f8fafc; }
        @media (max-width: 820px) {
            .form-inline { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="topbar">
    <div class="topbar-brand">
        <img src="logo.png.webp" alt="Logo" class="topbar-logo">
        <div>
            <h2>Dashboard Admin</h2>
            <small>Kelola data lapangan, harga, status ketersediaan & konfirmasi booking</small>
        </div>
    </div>
    <a href="logout.php" class="logout">Logout (<?= htmlspecialchars($_SESSION['username']); ?>)</a>
</div>
    </div>

    <div class="container">
        <?php if ($pesan): ?>
            <div class="alert"><?= $pesan; ?></div>
        <?php endif; ?>

        <div class="stats">
            <div class="stat-card">
                <span>Total Lapangan</span>
                <h3><?= $jml_lapangan; ?></h3>
            </div>
            <div class="stat-card">
                <span>Lapangan Tersedia</span>
                <h3><?= $jml_tersedia; ?></h3>
            </div>
            <div class="stat-card">
                <span>Booking Aktif (Admin)</span>
                <h3><?= $jml_booking; ?></h3>
            </div>
        </div>

        <div class="card">
            <h3>Tambah Lapangan Baru</h3>
            <form method="POST" class="form-inline">
                <input type="text" name="nama_lapangan" placeholder="Nama Lapangan" required>
                <select name="jenis_olahraga" required>
                    <option value="Futsal">Futsal</option>
                    <option value="Badminton">Badminton</option>
                </select>
                <input type="text" name="jenis_lantai" placeholder="Jenis Lantai (Vinyl/Karpet)" required>
                <input type="number" name="harga_per_jam" placeholder="Harga / Jam (Rp)" required>
                <button type="submit" name="tambah_lapangan" class="btn-primary">+ Tambah</button>
            </form>
        </div>

        <div class="card">
            <h3>Kelola & Edit Status Lapangan</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lapangan</th>
                            <th>Jenis</th>
                            <th>Lantai</th>
                            <th>Harga / Jam (Rp)</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($data_lapangan)): ?>
                        <tr>
                            <form method="POST">
                                <input type="hidden" name="id_lapangan" value="<?= $row['id_lapangan']; ?>">
                                <td><?= $no++; ?></td>
                                <td><input type="text" name="nama_lapangan" value="<?= htmlspecialchars($row['nama_lapangan']); ?>" required></td>
                                <td><?= htmlspecialchars($row['jenis_olahraga']); ?></td>
                                <td><?= htmlspecialchars($row['jenis_lantai']); ?></td>
                                <td><input type="number" name="harga_per_jam" value="<?= $row['harga_per_jam']; ?>" required></td>
                                <td>
                                    <select name="status_lapangan">
                                        <option value="Tersedia" <?= $row['status_lapangan'] === 'Tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                                        <option value="Perbaikan" <?= $row['status_lapangan'] === 'Perbaikan' ? 'selected' : ''; ?>>Perbaikan</option>
                                    </select>
                                </td>
                                <td><button type="submit" name="update_lapangan" class="btn-save">Simpan</button></td>
                            </form>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h3>Daftar Booking Masuk</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>Lapangan</th>
                            <th>Tanggal & Jam</th>
                            <th>Total (Rp)</th>
                            <th>Status Booking</th>
                            <th>Status Bayar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($data_booking) === 0): ?>
                            <tr><td colspan="7" style="text-align:center; color:#64748b; padding:24px;">Belum ada booking masuk.</td></tr>
                        <?php endif; ?>
                        <?php while ($b = mysqli_fetch_assoc($data_booking)): ?>
                        <tr>
                            <form method="POST">
                                <input type="hidden" name="id_booking" value="<?= $b['id_booking']; ?>">
                                <td><strong><?= htmlspecialchars($b['nama_pelanggan']); ?></strong></td>
                                <td><?= htmlspecialchars($b['nama_lapangan']); ?></td>
                                <td><?= $b['tanggal_main']; ?><br><small style="color:#64748b;"><?= substr($b['jam_mulai'],0,5); ?> - <?= substr($b['jam_selesai'],0,5); ?></small></td>
                                <td>Rp <?= number_format($b['total_harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <select name="status_booking">
                                        <option value="Menunggu" <?= $b['status_booking'] === 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                        <option value="Dikonfirmasi" <?= $b['status_booking'] === 'Dikonfirmasi' ? 'selected' : ''; ?>>Dikonfirmasi</option>
                                        <option value="Selesai" <?= $b['status_booking'] === 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                        <option value="Dibatalkan" <?= $b['status_booking'] === 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="status_bayar">
                                        <option value="Belum Lunas" <?= $b['status_bayar'] === 'Belum Lunas' ? 'selected' : ''; ?>>Belum Lunas</option>
                                        <option value="Lunas" <?= $b['status_bayar'] === 'Lunas' ? 'selected' : ''; ?>>Lunas</option>
                                    </select>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <button type="submit" name="update_booking" class="btn-save">Update</button>
                                        <button type="submit" name="hapus_booking" class="btn-delete" onclick="return confirm('Hapus booking ini dari daftar admin? Riwayat di akun pelanggan tetap tersimpan.')">Hapus</button>
                                    </div>
                                </td>
                            </form>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>