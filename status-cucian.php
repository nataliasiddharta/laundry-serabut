<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'auth.php';
include 'koneksi.php';

$user_nama = $_SESSION['nama'] ?? $_SESSION['username'] ?? 'Admin';
$user_role = $_SESSION['role'] ?? 'Admin';

if (isset($_POST['ubah_status'])) {
    $id_pel = $_POST['id_pelanggan'];
    $status_baru = $_POST['status_baru'];
    mysqli_query($conn, "UPDATE pelanggan SET status = '$status_baru' WHERE id_pelanggan = '$id_pel'");
    echo "<script>window.location.href='status-cucian.php';</script>";
    exit();
}

// Logika Pencarian
$search = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$where = $search != '' ? "WHERE nama LIKE '%$search%' OR telepon LIKE '%$search%'" : "";

$query = mysqli_query($conn, "SELECT * FROM pelanggan $where ORDER BY id_pelanggan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Cucian | Laundry Serabut</title>
    <style>
        :root {
            --bg: #0d0118; --cyan: #00D9F5; --magenta: #FF2D8F; --gold: #f5c542; --green: #2ecc71;
            --card: rgba(255, 255, 255, 0.04); --border: rgba(255, 255, 255, 0.08);
            --text: #f0eaf8; --muted: rgba(240, 234, 248, 0.45); --sidebar-w: 260px;
        }
        [data-theme="light"] {
            --bg: #f5f6fa; --card: #ffffff; --border: rgba(12, 3, 34, 0.08); --text: #120322; --muted: rgba(18, 3, 34, 0.55);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { min-height: 100%; background-color: var(--bg); color: var(--text); font-family: 'Segoe UI', sans-serif; transition: background-color 0.3s ease, color 0.3s ease; }
        .main-content { margin-left: var(--sidebar-w); padding: 36px 32px 60px; min-height: 100vh; }
        @media (max-width: 880px) { .main-content { margin-left: 0; padding: 24px 16px 48px; } }

        .header-section { margin-bottom: 28px; display: flex; justify-content: space-between; align-items: flex-end; }
        .header-section h1 { font-size: 1.6rem; font-weight: 800; }
        .header-section p { color: var(--muted); font-size: 0.85rem; margin-top: 5px; }

        /* Search Bar Style */
        .search-form { display: flex; }
        .search-input { background: var(--card); border: 1px solid var(--border); padding: 10px 16px; border-radius: 8px; color: var(--text); outline: none; width: 250px; }
        .search-input:focus { border-color: var(--cyan); }

        .table-container { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 24px; overflow-x: auto; }
        .laundry-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem; }
        .laundry-table th { padding: 14px 16px; color: var(--cyan); font-weight: 700; text-transform: uppercase; font-size: 0.75rem; border-bottom: 2px solid rgba(0, 217, 245, 0.2); }
        [data-theme="light"] .laundry-table th { color: #007fa1; }
        .laundry-table td { padding: 16px; color: var(--text); border-bottom: 1px solid var(--border); }

        .cust-name { font-weight: 700; display: block; }
        .cust-phone { font-size: 0.75rem; color: var(--muted); margin-top: 2px; }

        .select-status { padding: 8px 12px; background: rgba(255, 255, 255, 0.04); border: 1px solid var(--border); border-radius: 10px; color: var(--text); font-family: inherit; font-size: 0.82rem; outline: none; cursor: pointer; }
        .select-status.st-baru { color: var(--magenta); border-color: rgba(255,45,143,0.4); background: rgba(255,45,143,0.06); }
        .select-status.st-proses { color: var(--gold); border-color: rgba(245,197,66,0.4); background: rgba(245,197,66,0.06); }
        .select-status.st-selesai { color: var(--green); border-color: rgba(46,204,113,0.4); background: rgba(46,204,113,0.06); }

        .btn-action { display: inline-flex; align-items: center; padding: 6px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 600; text-decoration: none; margin-right: 6px; }
        .btn-edit { background: rgba(0, 217, 245, 0.08); border: 1px solid rgba(0, 217, 245, 0.3); color: var(--cyan); }
        [data-theme="light"] .btn-edit { color: #007fa1; border-color: rgba(0,217,245,0.5); }
        .btn-delete { background: rgba(255, 45, 143, 0.08); border: 1px solid rgba(255, 45, 143, 0.3); color: var(--magenta); }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <div class="header-section">
        <div>
            <h1>Status Cucian Pelanggan</h1>
            <p>Pantau dan perbarui tahapan proses pengerjaan laundry secara real-time</p>
        </div>
        <form method="GET" class="search-form">
            <input type="text" name="cari" class="search-input" placeholder="Cari nama atau telepon..." value="<?= htmlspecialchars($search); ?>">
        </form>
    </div>
    <div class="table-container">
        <table class="laundry-table">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Berat</th>
                    <th>Harga</th>
                    <th>Status Proses</th>
                    <th>Tgl Masuk</th>
                    <th>Estimasi Keluar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_array($query)) { 
                    $status_sekarang = $row['status'] ?? 'Baru';
                    $cls_status = ($status_sekarang === 'Proses') ? 'st-proses' : (($status_sekarang === 'Selesai') ? 'st-selesai' : 'st-baru');
                ?>
                <tr>
                    <td>
                        <span class="cust-name"><?= htmlspecialchars($row['nama']); ?></span>
                        <span class="cust-phone"><?= htmlspecialchars($row['telepon']); ?></span>
                    </td>
                    <td><b><?= htmlspecialchars($row['berat']); ?></b> kg</td>
                    <td style="color: var(--cyan); font-weight: 700;">Rp <?= number_format($row['harga']); ?></td>
                    <td>
                        <form action="" method="POST" style="margin:0;">
                            <input type="hidden" name="id_pelanggan" value="<?= $row['id_pelanggan']; ?>">
                            <input type="hidden" name="ubah_status" value="1">
                            <select name="status_baru" class="select-status <?= $cls_status; ?>" onchange="this.form.submit()">
                                <option value="Baru" <?= $status_sekarang === 'Baru' ? 'selected' : '' ?>>Baru</option>
                                <option value="Proses" <?= $status_sekarang === 'Proses' ? 'selected' : '' ?>>Proses</option>
                                <option value="Selesai" <?= $status_sekarang === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </form>
                    </td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal_masuk'])); ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal_keluar'])); ?></td>
                    <td>
                        <a href="ubah.php?id=<?= $row['id_pelanggan']; ?>" class="btn-action btn-edit">Ubah</a>
                        <a href="proses-hapus.php?id=<?= $row['id_pelanggan']; ?>" class="btn-action btn-delete" onclick="return confirm('Hapus data transaksi pelanggan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>