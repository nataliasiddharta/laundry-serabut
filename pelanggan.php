<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'auth.php';
include 'koneksi.php';

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan = '$id'");
    echo "<script>window.location.href='pelanggan.php';</script>"; exit();
}

// Logika Pencarian
$search = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$where = $search != '' ? "WHERE p.nama LIKE '%$search%' OR p.telepon LIKE '%$search%'" : "";

$query = mysqli_query($conn, "SELECT p.*, pk.nama_paket, pk.harga as harga_per_kg FROM pelanggan p LEFT JOIN paket pk ON p.id_layanan = pk.id_layanan $where ORDER BY p.id_pelanggan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan | Laundry Serabut</title>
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
        .cust-phone { font-size: 0.78rem; color: var(--muted); margin-top: 2px; }
        .badge-bayar { padding: 4px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 600; border: 1px solid var(--border); }
        .badge-status { padding: 4px 12px; border-radius: 22px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; }
        .badge-status.badge-baru { background: rgba(255,45,143,0.15); color: var(--magenta); }
        .badge-status.badge-proses { background: rgba(245,197,66,0.12); color: var(--gold); }
        .badge-status.badge-selesai { background: rgba(46,204,113,0.12); color: var(--green); }

        .btn-edit, .btn-delete { display: inline-flex; align-items: center; padding: 6px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 600; text-decoration: none; margin-right: 6px; }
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
            <h1>Data Pelanggan</h1>
            <p>Manajemen data informasi beserta histori transaksi laundry pelanggan</p>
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
                    <th>Layanan / Paket</th>
                    <th>Berat</th>
                    <th>Total Harga</th>
                    <th>Keterangan</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_array($query)) { 
                    $st = $row['status'] ?? 'Baru';
                    $bayar = $row['metode_bayar'] ?? 'Tunai';
                ?>
                <tr>
                    <td>
                        <span class="cust-name"><?= htmlspecialchars($row['nama']); ?></span>
                        <span class="cust-phone"><?= htmlspecialchars($row['telepon']); ?></span>
                    </td>
                    <td>
                        <div><?= htmlspecialchars($row['nama_paket'] ?? 'Tidak ada'); ?></div>
                        <div style="font-size:0.75rem; color:var(--muted);">Rp <?= number_format($row['harga_per_kg'] ?? 0); ?>/kg</div>
                    </td>
                    <td><b><?= htmlspecialchars($row['berat']); ?></b> kg</td>
                    <td style="color:var(--cyan); font-weight:700;">Rp <?= number_format($row['harga']); ?></td>
                    <td><?= !empty($row['keterangan']) ? htmlspecialchars($row['keterangan']) : '-'; ?></td>
                    <td><span class="badge-bayar"><?= htmlspecialchars($bayar); ?></span></td>
                    <td><span class="badge-status badge-<?= strtolower($st) ?>"><?= $st ?></span></td>
                    <td>
                        <a href="ubah.php?id=<?= $row['id_pelanggan']; ?>" class="btn-edit">Edit</a>
                        <a href="pelanggan.php?hapus=<?= $row['id_pelanggan']; ?>" class="btn-delete" onclick="return confirm('Hapus pelanggan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>