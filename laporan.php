<?php
error_reporting(E_ALL); ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'auth.php';
if (function_exists('cek_admin')) { cek_admin(); } 
include 'koneksi.php';

if ($_SESSION['role'] !== 'Admin') {
    echo "<script>alert('Akses ditolak! Halaman ini hanya untuk Admin.'); window.location.href='index.php';</script>";
    exit();
}

$query_masuk = mysqli_query($conn, "SELECT SUM(total_harga) as total_masuk FROM transaksi");
if(!$query_masuk) {
    $query_masuk = mysqli_query($conn, "SELECT SUM(harga) as total_masuk FROM pelanggan");
}
$data_masuk = mysqli_fetch_assoc($query_masuk);
$total_pendapatan = $data_masuk['total_masuk'] ?? 0;

$query_keluar = mysqli_query($conn, "SELECT SUM(jumlah) as total_keluar FROM pengeluaran");
$data_keluar = mysqli_fetch_assoc($query_keluar);
$total_pengeluaran = $data_keluar['total_keluar'] ?? 0;

$laba_bersih = $total_pendapatan - $total_pengeluaran;
$profit_margin = $total_pendapatan > 0 ? round(($laba_bersih / $total_pendapatan) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan | Laundry Serabut</title>
    <style>
        :root { 
            --bg: #0d0118; --cyan: #00D9F5; --magenta: #FF2D8F; --sidebar-w: 260px; 
            --card: rgba(255, 255, 255, 0.04); --border: rgba(255, 255, 255, 0.08);
            --text: #f0eaf8; --muted: rgba(240, 234, 248, 0.45); --green: #2ecc71;
        }
        [data-theme="light"] { 
            --bg: #f5f6fa; --card: #ffffff; --border: rgba(12, 3, 34, 0.08); 
            --text: #120322; --muted: rgba(18, 3, 34, 0.55); 
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        html, body { 
            min-height: 100%; background-color: var(--bg); color: var(--text); 
            font-family: 'Segoe UI', Tahoma, sans-serif; transition: 0.3s; 
        }
        
        body::before { 
            content: ""; position: fixed; inset: 0; 
            background: radial-gradient(ellipse at 15% 10%, rgba(255,45,143,0.13) 0%, transparent 45%), 
                        radial-gradient(ellipse at 85% 85%, rgba(0,217,245,0.09) 0%, transparent 45%); 
            pointer-events: none; z-index: -1; 
        }

        .page { margin-left: var(--sidebar-w); padding: 36px 32px 60px; min-height: 100vh; }
        @media (max-width: 880px) { .page { margin-left: 0; padding: 24px 16px 48px; } }

        .page-header { margin-bottom: 28px; }
        .page-header h1 { font-size: 1.6rem; font-weight: 800; color: var(--text); }
        .page-header h1 span { font-size: 0.85rem; color: var(--muted); font-weight: 400; display: block; margin-top: 5px; }

        .cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
        
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 24px; backdrop-filter: blur(20px); transition: 0.2s; position: relative; }
        .card::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; border-radius: 20px 20px 0 0; }
        
        .card.pemasukan::after { background: var(--cyan); }
        .card.pengeluaran::after { background: var(--magenta); }
        .card.laba::after { background: var(--green); }
        .card.margin::after { background: #cc88ff; }

        .card h3 { font-size: 0.72rem; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; font-weight: 700; }
        .card .value { font-size: 1.65rem; font-weight: 800; margin-top: 10px; line-height: 1.2; color: var(--text); }
        
        .card.pemasukan .value { color: var(--cyan); }
        .card.pengeluaran .value { color: var(--magenta); }
        .card.laba .value { color: var(--green); }
        .card.margin .value { color: #cc88ff; }

        .info-box { background: rgba(0, 217, 245, 0.04); border: 1px dashed rgba(0, 217, 245, 0.25); border-radius: 16px; padding: 18px; margin-top: 24px; font-size: 0.88rem; line-height: 1.5; color: var(--text); }
        .info-box b { color: var(--cyan); }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="page">
    <div class="page-header">
        <h1>Neraca Keuangan Toko</h1>
        <span>Informasi akumulasi pembukuan omset kotor, pengeluaran operasional, dan laba bersih</span>
    </div>
    
    <div class="cards-grid">
        <div class="card pemasukan">
            <h3>Total Pemasukan (Omset)</h3>
            <div class="value">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></div>
        </div>
        
        <div class="card pengeluaran">
            <h3>Total Pengeluaran Ops</h3>
            <div class="value">Rp <?= number_format($total_pengeluaran, 0, ',', '.'); ?></div>
        </div>
        
        <div class="card laba">
            <h3>Laba Bersih</h3>
            <div class="value">Rp <?= number_format($laba_bersih, 0, ',', '.'); ?></div>
        </div>

        <div class="card margin">
            <h3>Persentase Efisiensi Bisnis</h3>
            <div class="value"><?= $profit_margin; ?>% Profit</div>
        </div>
    </div>

    <div class="info-box">
        Catatan: Angka neraca keuangan di atas dihitung secara otomatis berdasarkan total akumulasi seluruh transaksi cucian masuk yang valid dikurangi pengadaan operasional berkala. Pastikan data pengeluaran dicatat secara disiplin.
    </div>
</div>
</body>
</html>