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

// Statistik bulan berjalan
$pendapatan_bulan  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(harga) as total FROM pelanggan WHERE MONTH(tanggal_masuk)=MONTH(NOW()) AND YEAR(tanggal_masuk)=YEAR(NOW())"))['total'] ?? 0;
$pengeluaran_bulan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM pengeluaran WHERE MONTH(tanggal)=MONTH(NOW()) AND YEAR(tanggal)=YEAR(NOW())"))['total'] ?? 0;
$laba_bulan        = $pendapatan_bulan - $pengeluaran_bulan;
$jml_trx_total     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM pelanggan"))['c'] ?? 0;
$avg_transaksi     = $jml_trx_total > 0 ? round($total_pendapatan / $jml_trx_total) : 0;

// Tren 6 bulan terakhir
$bulan_label = []; $bulan_masuk = []; $bulan_keluar = []; $bulan_laba = [];
$maxBar = 1;
for ($i = 5; $i >= 0; $i--) {
    $m = date('n', strtotime("-$i month"));
    $y = date('Y', strtotime("-$i month"));
    $bulan_label[] = date('M Y', strtotime("-$i month"));
    $masuk  = (int)(mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(harga) as total FROM pelanggan WHERE MONTH(tanggal_masuk)=$m AND YEAR(tanggal_masuk)=$y"))['total'] ?? 0);
    $keluar = (int)(mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM pengeluaran WHERE MONTH(tanggal)=$m AND YEAR(tanggal)=$y"))['total'] ?? 0);
    $bulan_masuk[]  = $masuk;
    $bulan_keluar[] = $keluar;
    $bulan_laba[]   = $masuk - $keluar;
    if ($masuk  > $maxBar) $maxBar = $masuk;
    if ($keluar > $maxBar) $maxBar = $keluar;
}

// Rincian pengeluaran terbaru
$rinci_keluar = [];
$res_keluar = mysqli_query($conn, "SELECT * FROM pengeluaran ORDER BY tanggal DESC, id_pengeluaran DESC LIMIT 10");
if ($res_keluar) { while ($r = mysqli_fetch_assoc($res_keluar)) { $rinci_keluar[] = $r; } }

// Rincian transaksi pemasukan terbaru
$rinci_masuk = [];
$res_masuk = mysqli_query($conn, "SELECT p.nama, p.harga, p.tanggal_masuk, pk.nama_paket FROM pelanggan p LEFT JOIN paket pk ON p.id_layanan=pk.id_layanan ORDER BY p.id_pelanggan DESC LIMIT 10");
if ($res_masuk) { while ($r = mysqli_fetch_assoc($res_masuk)) { $rinci_masuk[] = $r; } }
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
            --text: #f0eaf8; --muted: rgba(240, 234, 248, 0.45); --green: #2ecc71; --gold: #f5c542;
        }
        [data-theme="light"] { 
            --bg: #f5f6fa; --card: #ffffff; --border: rgba(12, 3, 34, 0.08); 
            --text: #120322; --muted: rgba(18, 3, 34, 0.55); 
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { min-height: 100%; background-color: var(--bg); color: var(--text); font-family: 'Segoe UI', sans-serif; transition: background-color 0.3s, color 0.3s; }
        body::before { content: ""; position: fixed; inset: 0; background: radial-gradient(ellipse at 15% 10%, rgba(255,45,143,0.13) 0%, transparent 45%), radial-gradient(ellipse at 85% 85%, rgba(0,217,245,0.09) 0%, transparent 45%); pointer-events: none; z-index: -1; }
        .page { margin-left: var(--sidebar-w); padding: 36px 32px 60px; min-height: 100vh; }
        @media (max-width: 880px) { .page { margin-left: 0; padding: 24px 16px 48px; } }

        /* Header */
        .page-header { margin-bottom: 28px; }
        .page-header h1 { font-size: 1.6rem; font-weight: 800; }
        .page-header p { color: var(--muted); font-size: 0.85rem; margin-top: 5px; }

        /* Stat cards */
        .cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 24px; position: relative; }
        .card::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; border-radius: 20px 20px 0 0; background: var(--ac); }
        .card h3 { font-size: 0.68rem; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; font-weight: 700; margin-bottom: 10px; }
        .card .value { font-size: 1.5rem; font-weight: 800; color: var(--ac); line-height: 1.2; }
        .card .value.sm { font-size: 1.15rem; }
        .card .sub { font-size: 0.72rem; color: var(--muted); margin-top: 6px; }

        /* Divider */
        .divider { display: flex; align-items: center; gap: 14px; margin: 32px 0 18px; }
        .divider span { font-size: 0.68rem; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; color: var(--muted); white-space: nowrap; }
        .divider hr { flex: 1; border: none; border-top: 1px solid var(--border); }

        /* Chart bar area */
        .chart-card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 24px 28px; margin-bottom: 28px; }
        .chart-title { font-size: 0.8rem; font-weight: 700; color: var(--muted); letter-spacing: 0.6px; text-transform: uppercase; margin-bottom: 22px; }
        .trend-chart { display: flex; align-items: flex-end; gap: 6px; height: 140px; }
        .trend-group { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 5px; height: 100%; justify-content: flex-end; }
        .trend-bars { display: flex; gap: 4px; align-items: flex-end; width: 100%; justify-content: center; }
        .trend-bar { width: 12px; border-radius: 4px 4px 0 0; min-height: 4px; }
        .trend-lbl { font-size: 0.6rem; color: var(--muted); text-align: center; white-space: nowrap; }
        .trend-legend { display: flex; gap: 20px; margin-top: 14px; flex-wrap: wrap; }
        .trend-legend-item { display: flex; align-items: center; gap: 7px; font-size: 0.75rem; color: var(--muted); }
        .legend-dot { width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0; }

        /* Laba per bulan bar */
        .laba-chart { display: flex; align-items: flex-end; gap: 6px; height: 100px; margin-top: 18px; border-top: 1px solid var(--border); padding-top: 18px; }
        .laba-wrap { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px; height: 100%; justify-content: flex-end; }
        .laba-bar { width: 100%; border-radius: 4px 4px 0 0; min-height: 4px; }

        /* 2-col grid chart+table */
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 28px; }
        @media (max-width: 880px) { .two-col { grid-template-columns: 1fr; } }

        /* Tables */
        .table-card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 22px 24px; }
        .table-card h3 { font-size: 0.78rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 16px; }
        .mini-table { width: 100%; border-collapse: collapse; font-size: 0.83rem; }
        .mini-table th { padding: 8px 10px; color: var(--cyan); font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border); text-align: left; }
        [data-theme="light"] .mini-table th { color: #007fa1; }
        .mini-table td { padding: 10px 10px; border-bottom: 1px solid var(--border); color: var(--text); }
        .mini-table tr:last-child td { border-bottom: none; }

        /* Info box */
        .info-box { background: rgba(0,217,245,0.04); border: 1px dashed rgba(0,217,245,0.25); border-radius: 16px; padding: 18px; margin-top: 28px; font-size: 0.85rem; line-height: 1.6; color: var(--muted); }
        .info-box b { color: var(--cyan); }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="page">

    <div class="page-header">
        <h1>Laporan Keuangan</h1>
        <p>Akumulasi pembukuan omset, pengeluaran operasional, dan analisis laba bersih</p>
    </div>

    <!-- ── Kartu Ringkasan ── -->
    <div class="cards-grid">
        <div class="card" style="--ac:var(--cyan)">
            <h3>Total Omset</h3>
            <div class="value sm">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
            <div class="sub">Bulan ini: Rp <?= number_format($pendapatan_bulan, 0, ',', '.') ?></div>
        </div>
        <div class="card" style="--ac:var(--magenta)">
            <h3>Total Pengeluaran Ops</h3>
            <div class="value sm">Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></div>
            <div class="sub">Bulan ini: Rp <?= number_format($pengeluaran_bulan, 0, ',', '.') ?></div>
        </div>
        <div class="card" style="--ac:<?= $laba_bersih >= 0 ? 'var(--green)' : 'var(--magenta)' ?>">
            <h3>Laba Bersih</h3>
            <div class="value sm" style="color:<?= $laba_bersih >= 0 ? 'var(--green)' : 'var(--magenta)' ?>">
                <?= $laba_bersih < 0 ? '−' : '' ?>Rp <?= number_format(abs($laba_bersih), 0, ',', '.') ?>
            </div>
            <div class="sub">Bulan ini: <?= $laba_bulan < 0 ? '−' : '' ?>Rp <?= number_format(abs($laba_bulan), 0, ',', '.') ?></div>
        </div>
        <div class="card" style="--ac:<?= $profit_margin >= 0 ? 'var(--gold)' : 'var(--magenta)' ?>">
            <h3>Profit Margin</h3>
            <div class="value" style="color:<?= $profit_margin >= 0 ? 'var(--gold)' : 'var(--magenta)' ?>"><?= $profit_margin ?>%</div>
            <div class="sub">Rata-rata/trx: Rp <?= number_format($avg_transaksi, 0, ',', '.') ?></div>
        </div>
    </div>

    <!-- ── Grafik Tren 6 Bulan ── -->
    <div class="divider"><span>Grafik 6 Bulan Terakhir</span><hr></div>

    <div class="chart-card">
        <div class="chart-title">Pemasukan vs Pengeluaran per Bulan</div>
        <div class="trend-chart">
            <?php foreach ($bulan_masuk as $i => $m):
                $pM = $maxBar > 0 ? max(4, round(($m / $maxBar) * 100)) : 4;
                $pK = $maxBar > 0 ? max(4, round(($bulan_keluar[$i] / $maxBar) * 100)) : 4;
            ?>
            <div class="trend-group">
                <div class="trend-bars">
                    <div class="trend-bar" style="height:<?= $pM ?>%;background:var(--cyan);opacity:0.85;" title="Masuk: Rp <?= number_format($m) ?>"></div>
                    <div class="trend-bar" style="height:<?= $pK ?>%;background:var(--magenta);opacity:0.75;" title="Keluar: Rp <?= number_format($bulan_keluar[$i]) ?>"></div>
                </div>
                <div class="trend-lbl"><?= $bulan_label[$i] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="trend-legend">
            <div class="trend-legend-item"><div class="legend-dot" style="background:var(--cyan)"></div> Pemasukan</div>
            <div class="trend-legend-item"><div class="legend-dot" style="background:var(--magenta)"></div> Pengeluaran</div>
        </div>

        <!-- Laba per bulan -->
        <div class="chart-title" style="margin-top:0;margin-bottom:0;">Laba / Rugi per Bulan</div>
        <?php
            $maxLaba = 1;
            foreach ($bulan_laba as $l) { if (abs($l) > $maxLaba) $maxLaba = abs($l); }
        ?>
        <div class="laba-chart">
            <?php foreach ($bulan_laba as $i => $l):
                $pL = $maxLaba > 0 ? max(4, round((abs($l) / $maxLaba) * 90)) : 4;
                $color = $l >= 0 ? 'var(--green)' : 'var(--magenta)';
            ?>
            <div class="laba-wrap">
                <div style="font-size:0.6rem;color:<?= $color ?>;font-weight:700;"><?= $l < 0 ? '−' : '+' ?></div>
                <div class="laba-bar" style="height:<?= $pL ?>%;background:<?= $color ?>;opacity:0.8;" title="Laba: <?= $l < 0 ? '-' : '' ?>Rp <?= number_format(abs($l)) ?>"></div>
                <div class="trend-lbl"><?= $bulan_label[$i] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ── Tabel Rincian ── -->
    <div class="divider"><span>Rincian Terbaru</span><hr></div>

    <div class="two-col">
        <!-- Pemasukan -->
        <div class="table-card">
            <h3>10 Transaksi Masuk Terakhir</h3>
            <table class="mini-table">
                <thead><tr><th>Pelanggan</th><th>Paket</th><th>Tanggal</th><th>Nominal</th></tr></thead>
                <tbody>
                    <?php if (empty($rinci_masuk)): ?>
                    <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:20px;">Belum ada data</td></tr>
                    <?php else: foreach ($rinci_masuk as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['nama']) ?></td>
                        <td style="color:var(--muted);font-size:0.78rem;"><?= htmlspecialchars($r['nama_paket'] ?? '-') ?></td>
                        <td style="color:var(--muted);font-size:0.78rem;"><?= date('d/m/y', strtotime($r['tanggal_masuk'])) ?></td>
                        <td style="color:var(--cyan);font-weight:700;">Rp <?= number_format($r['harga'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pengeluaran -->
        <div class="table-card">
            <h3>10 Pengeluaran Terakhir</h3>
            <table class="mini-table">
                <thead><tr><th>Keterangan</th><th>Tanggal</th><th>Nominal</th></tr></thead>
                <tbody>
                    <?php if (empty($rinci_keluar)): ?>
                    <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:20px;">Belum ada data</td></tr>
                    <?php else: foreach ($rinci_keluar as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['keterangan']) ?></td>
                        <td style="color:var(--muted);font-size:0.78rem;"><?= date('d/m/y', strtotime($r['tanggal'])) ?></td>
                        <td style="color:var(--magenta);font-weight:700;">Rp <?= number_format($r['jumlah'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="info-box">
        <b>Catatan:</b> Angka neraca dihitung otomatis dari seluruh akumulasi transaksi cucian yang valid dikurangi pengeluaran operasional. Laba berwarna <b style="color:var(--magenta)">merah</b> berarti kondisi <b style="color:var(--magenta)">rugi</b> — pengeluaran melebihi pemasukan. Pastikan data pengeluaran dicatat secara disiplin agar laporan akurat.
    </div>

</div>
</body>
</html>