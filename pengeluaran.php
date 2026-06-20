<?php
error_reporting(E_ALL); ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'auth.php';
if (function_exists('cek_admin')) { cek_admin(); }
include 'koneksi.php';

if ($_SESSION['role'] !== 'Admin') {
    echo "<script>alert('Akses ditolak!'); window.location.href='index.php';</script>";
    exit();
}

if (isset($_POST['tambah_pengeluaran'])) {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $jumlah = (int)preg_replace('/[^0-9]/', '', $_POST['jumlah']);
    
    mysqli_query($conn, "INSERT INTO pengeluaran (tanggal, keterangan, jumlah) VALUES ('$tanggal', '$keterangan', '$jumlah')");
    echo "<script>window.location.href='pengeluaran.php';</script>"; exit();
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM pengeluaran WHERE id_pengeluaran = '$id'");
    echo "<script>window.location.href='pengeluaran.php';</script>"; exit();
}

// Logika search
$where = "1=1";
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

if ($search) {
    $where .= " AND keterangan LIKE '%$search%'";
}

$query = mysqli_query($conn, "SELECT * FROM pengeluaran WHERE $where ORDER BY tanggal DESC, id_pengeluaran DESC");

// Hitung total pengeluaran
$total_query = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM pengeluaran WHERE $where");
$total_row = mysqli_fetch_assoc($total_query);
$total_pengeluaran = $total_row['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengeluaran Operasional | Laundry Serabut</title>
    <style>
        :root { 
            --bg: #0d0118; --cyan: #00D9F5; --magenta: #FF2D8F; --sidebar-w: 260px; 
            --card: rgba(255, 255, 255, 0.04); --border: rgba(255, 255, 255, 0.08);
            --text: #f0eaf8; --muted: rgba(240, 234, 248, 0.45);
        }
        [data-theme="light"] { 
            --bg: #f5f6fa; --card: #ffffff; --border: rgba(12, 3, 34, 0.1); 
            --text: #120322; --muted: #666;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        html, body { min-height: 100%; background-color: var(--bg); color: var(--text); font-family: 'Segoe UI', sans-serif; transition: 0.3s; }
        
        .page { margin-left: var(--sidebar-w); padding: 36px 32px 60px; min-height: 100vh; }
        @media (max-width: 880px) { .page { margin-left: 0; padding: 16px 12px 40px; } }

        .page-header { margin-bottom: 28px; }
        .page-header h1 { font-size: 1.6rem; font-weight: 800; color: var(--text); }
        .page-header p { color: var(--muted); font-size: 0.85rem; margin-top: 5px; }
        @media (max-width: 880px) { 
            .page-header h1 { font-size: 1.3rem; }
            .page-header p { font-size: 0.75rem; }
            .page-header { margin-bottom: 20px; }
        }

        .form-container { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 24px; margin-bottom: 24px; }
        .form-container h3 { font-size: 1.05rem; font-weight: 700; color: var(--text); margin-bottom: 16px; text-transform: uppercase; }
        @media (max-width: 880px) {
            .form-container { border-radius: 16px; padding: 14px; margin-bottom: 16px; }
            .form-container h3 { font-size: 0.9rem; margin-bottom: 12px; }
        }
        
        .form-row { display: grid; grid-template-columns: 1.2fr 2fr 1.2fr auto; gap: 16px; align-items: flex-end; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-size: 0.78rem; font-weight: 600; color: var(--text); }
        
        input { width: 100%; padding: 12px 16px; background: var(--bg); border: 1px solid var(--border); border-radius: 12px; color: var(--text); font-family: inherit; transition: 0.2s; }
        [data-theme="light"] input { background: #f0f0f0; border-color: #ddd; }
        input:focus { border-color: var(--cyan); }

        .btn-submit { padding: 12px 24px; border-radius: 12px; background: var(--cyan); color: #000; font-weight: 700; border: none; cursor: pointer; transition: 0.2s; }
        .btn-submit:hover { opacity: 0.9; }

        .table-container { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 24px; }
        @media (max-width: 880px) {
            .table-container { border-radius: 16px; padding: 0; }
        }
        .laundry-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem; }
        .laundry-table th { padding: 14px 16px; color: var(--cyan); text-transform: uppercase; font-size: 0.75rem; border-bottom: 2px solid var(--border); }
        .laundry-table td { padding: 16px; color: var(--text); border-bottom: 1px solid var(--border); }
        
        .btn-delete { padding: 6px 14px; border-radius: 8px; text-decoration: none; background: rgba(255, 45, 143, 0.1); color: var(--magenta); border: 1px solid var(--magenta); }

        .filter-container { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 24px; margin-bottom: 24px; }
        .filter-row { display: grid; grid-template-columns: 1fr auto auto; gap: 12px; align-items: flex-end; }
        .btn-submit { padding: 12px 24px; border-radius: 12px; background: var(--cyan); color: #000; font-weight: 700; border: none; cursor: pointer; transition: 0.2s; font-size: 0.88rem; }
        .btn-submit:hover { opacity: 0.9; }
        .btn-reset { padding: 12px 24px; border-radius: 12px; background: rgba(0, 217, 245, 0.1); color: var(--cyan); border: 1px solid var(--cyan); font-weight: 600; cursor: pointer; transition: 0.2s; font-size: 0.78rem; text-decoration: none; display: inline-block; }
        .btn-reset:hover { background: rgba(0, 217, 245, 0.2); }

        .total-box { background: rgba(0, 217, 245, 0.08); border: 1px solid rgba(0, 217, 245, 0.2); border-radius: 16px; padding: 20px 24px; margin-bottom: 28px; display: flex; justify-content: space-between; align-items: center; }
        .total-box .label { font-size: 0.85rem; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .total-box .value { font-size: 1.6rem; font-weight: 800; color: var(--cyan); }
        [data-theme="light"] .total-box .value { color: #007fa1; }

        @media (max-width: 880px) {
            .form-row { grid-template-columns: 1fr; }
            .filter-row { grid-template-columns: 1fr; gap: 10px; }
            .filter-container { padding: 16px; }
            .form-group label { font-size: 0.75rem; }
            input { padding: 10px 12px; font-size: 0.85rem; }
            .btn-submit { padding: 10px 20px; font-size: 0.8rem; }
            .btn-reset { padding: 8px 14px; font-size: 0.75rem; }
            .total-box { padding: 14px 16px; }
            .total-box .value { font-size: 1.2rem; }
            .form-container { padding: 16px; }
            .form-container h3 { font-size: 0.95rem; margin-bottom: 12px; }
            .table-container { padding: 0; background: transparent; border: none; }
            .laundry-table, thead, tbody, th, td, tr { display: block; }
            thead { display: none; }
            tr { background: var(--card); border: 1px solid var(--border); border-radius: 16px; padding: 14px; margin-bottom: 12px; }
            td { display: flex; justify-content: space-between; padding: 6px 0; border: none; font-size: 0.85rem; }
            td::before { content: attr(data-label); font-weight: 700; color: var(--cyan); }
            td:last-child { display: block; text-align: right; margin-top: 8px; }
            .btn-delete { padding: 6px 12px; font-size: 0.75rem; }
        }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="page">
    <div class="page-header">
        <h1>Catatan Pengeluaran</h1>
        <p>Log pembukuan biaya operasional toko</p>
    </div>
    
    <div class="total-box">
        <div class="label">Total Pengeluaran</div>
        <div class="value">Rp <?= number_format($total_pengeluaran, 0, ',', '.'); ?></div>
    </div>
    
    <div class="filter-container">
        <form action="pengeluaran.php" method="GET" style="margin: 0;">
            <div class="filter-row">
                <div class="form-group" style="margin: 0;">
                    <label>Cari Keterangan</label>
                    <input type="text" name="search" placeholder="Contoh: Deterjen, sabun..." value="<?= htmlspecialchars($search); ?>">
                </div>
                <button type="submit" class="btn-submit" style="padding: 12px 24px; margin: 0;">Cari</button>
                <a href="pengeluaran.php" class="btn-reset">Reset</a>
            </div>
        </form>
    </div>
    
    <div class="form-container">
        <h3>Input Pengeluaran Baru</h3>
        <form action="pengeluaran.php" method="POST">
            <input type="hidden" name="tambah_pengeluaran" value="1">
            <div class="form-row">
                <div class="form-group"><label>Tanggal</label><input type="date" name="tanggal" required></div>
                <div class="form-group"><label>Keterangan</label><input type="text" name="keterangan" placeholder="Contoh: Deterjen" required></div>
                <div class="form-group"><label>Jumlah (Rp)</label><input type="text" name="jumlah" id="inputJumlah" placeholder="0" required></div>
                <button type="submit" class="btn-submit">Simpan</button>
            </div>
        </form>
    </div>

    <div class="table-container">
        <table class="laundry-table">
            <thead><tr><th>No</th><th>Tanggal</th><th>Keterangan</th><th>Biaya</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $no=1; while($row = mysqli_fetch_assoc($query)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td data-label="Tanggal"><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                    <td data-label="Keterangan"><?= htmlspecialchars($row['keterangan']); ?></td>
                    <td data-label="Biaya" style="color:var(--magenta); font-weight:700;">Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?></td>
                    <td><a href="pengeluaran.php?hapus=<?= $row['id_pengeluaran']; ?>" class="btn-delete" onclick="return confirm('Hapus?')">Hapus</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<script>
    document.querySelector('[name="tanggal"]').value = new Date().toISOString().split('T')[0];
    const input = document.getElementById('inputJumlah');
    input.addEventListener('keyup', function(e) {
        let val = this.value.replace(/[^0-9]/g, '');
        this.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    });
</script>
</body>
</html>