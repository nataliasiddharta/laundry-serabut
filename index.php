<?php
include 'auth.php';
include 'koneksi.php';

// Inisialisasi variabel user agar dashboard tidak blank karena error undefined variable
$user_nama = $_SESSION['nama'] ?? $_SESSION['username'] ?? 'Admin'; 

$total_pendapatan = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(harga) as total FROM pelanggan"))['total'] ?? 0;
$jml_baru     = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as jml FROM pelanggan WHERE status='Baru'"))['jml'] ?? 0;
$jml_proses   = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as jml FROM pelanggan WHERE status='Proses'"))['jml'] ?? 0;
$jml_selesai  = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as jml FROM pelanggan WHERE status='Selesai'"))['jml'] ?? 0;
$jml_total    = $jml_baru + $jml_proses + $jml_selesai;
$pendapatan_bulan = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(harga) as total FROM pelanggan WHERE MONTH(tanggal_masuk)=MONTH(NOW()) AND YEAR(tanggal_masuk)=YEAR(NOW())"))['total'] ?? 0;

// Statistik tambahan khusus Admin
if (isset($_SESSION['role']) && $_SESSION['role'] === 'Admin') {
    $total_pengeluaran = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM pengeluaran"))['total'] ?? 0;
    $pengeluaran_bulan = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM pengeluaran WHERE MONTH(tanggal)=MONTH(NOW()) AND YEAR(tanggal)=YEAR(NOW())"))['total'] ?? 0;
    $laba_bersih       = $total_pendapatan - $total_pengeluaran;
    $laba_bulan        = $pendapatan_bulan - $pengeluaran_bulan;
    $trx_hari_ini      = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as jml FROM pelanggan WHERE tanggal_masuk = CURDATE()"))['jml'] ?? 0;
    $pendapatan_hari   = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(harga) as total FROM pelanggan WHERE tanggal_masuk = CURDATE()"))['total'] ?? 0;
    $avg_transaksi     = $jml_total > 0 ? round($total_pendapatan / $jml_total) : 0;
    $jml_paket         = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as jml FROM paket"))['jml'] ?? 0;
    $jml_pelanggan     = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(DISTINCT nama) as jml FROM pelanggan"))['jml'] ?? 0;
    $profit_margin     = $total_pendapatan > 0 ? round(($laba_bersih / $total_pendapatan) * 100) : 0;
}

// Transaksi 7 hari terakhir (berdasarkan tanggal_masuk)
$hari_label = []; $hari_jml = []; $maxJml = 1;
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i day"));
    $hari_label[] = date('D', strtotime($tgl));
    $r = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as jml FROM pelanggan WHERE tanggal_masuk = '$tgl'"));
    $jml = (int)($r['jml'] ?? 0);
    $hari_jml[] = $jml;
    if ($jml > $maxJml) $maxJml = $jml;
}

// Daftar pelanggan untuk kartu transaksi (JOIN ke paket untuk nama layanan)
$list_pelanggan = [];
$res = mysqli_query($conn, "SELECT p.*, pk.nama_paket FROM pelanggan p LEFT JOIN paket pk ON p.id_layanan = pk.id_layanan ORDER BY p.id_pelanggan DESC");
if ($res) { while ($row = mysqli_fetch_assoc($res)) { $list_pelanggan[] = $row; } }

function badge_class($s) {
    if ($s === 'Baru') return 'badge-baru';
    if ($s === 'Proses') return 'badge-proses';
    return 'badge-selesai';
}

// Donut: persentase Baru / Proses / Selesai
$circ = 2 * M_PI * 70; // r=70
$pBaru = $jml_total > 0 ? $jml_baru / $jml_total : 0;
$pProses = $jml_total > 0 ? $jml_proses / $jml_total : 0;
$pSelesai = $jml_total > 0 ? $jml_selesai / $jml_total : 0;
$lenBaru = $circ * $pBaru;
$lenProses = $circ * $pProses;
$lenSelesai = $circ * $pSelesai;
$offProses = $lenBaru;
$offSelesai = $lenBaru + $lenProses;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Laundry Serabut — Dashboard</title>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --bg:#0d0118; --cyan:#00D9F5; --magenta:#FF2D8F; --gold:#f5c542; --green:#2ecc71;
  --card:rgba(255,255,255,0.04); --border:rgba(255,255,255,0.08);
  --text:#f0eaf8; --muted:rgba(240,234,248,0.45); --sidebar-w:260px;
}
[data-theme="light"] {
  --bg: #f5f6fa; --card: #ffffff; --border: rgba(12, 3, 34, 0.08); --text: #120322; --muted: rgba(18, 3, 34, 0.55);
}

html, body { min-height: 100%; background-color: var(--bg); color: var(--text); font-family: 'Segoe UI', sans-serif; transition: background-color 0.3s ease, color 0.3s ease; }
body { height: 100vh; overflow: hidden; }
body::before { content:""; position:fixed; inset:0; background: radial-gradient(ellipse at 15% 10%, rgba(255,45,143,0.13) 0%, transparent 45%), radial-gradient(ellipse at 85% 85%, rgba(0,217,245,0.09) 0%, transparent 45%); pointer-events:none; z-index:-1; }

.main { margin-left: var(--sidebar-w); padding: 36px 32px 60px; height: 100vh; overflow-y: auto; overflow-x: hidden; }
@media (max-width:880px){ .main{ margin-left:0; padding:24px 16px 48px; } }

.hero h1 { font-size:1.6rem; font-weight:800; }
.hero h1 em { color:var(--cyan); font-style:normal; }
[data-theme="light"] .hero h1 em { color:#007fa1; }
.hero p { color:var(--muted); font-size:0.85rem; margin-top:5px; }

.stats-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:16px; margin:28px 0 24px; }
.stat-card { background:var(--card); border:1px solid var(--border); border-radius:20px; padding:22px 20px; position:relative; overflow:hidden; }
.stat-card::after { content:''; position:absolute; top:0; left:0; right:0; height:2.5px; background:var(--ac); border-radius:20px 20px 0 0; }
.stat-value { font-size:1.9rem; font-weight:800; line-height:1; color:var(--ac); margin-bottom:5px; }
.stat-value.small { font-size:1.2rem; }
.stat-label { font-size:0.68rem; color:var(--muted); letter-spacing:1px; text-transform:uppercase; font-weight:600; }

.charts-grid { display:grid; grid-template-columns:1.4fr 1fr; gap:16px; margin-bottom:30px; }
@media (max-width:880px){ .charts-grid{ grid-template-columns:1fr; } }
.chart-card { background:var(--card); border:1px solid var(--border); border-radius:20px; padding:22px 24px; }
.chart-title { font-size:0.8rem; font-weight:700; color:var(--muted); letter-spacing:0.6px; text-transform:uppercase; margin-bottom:20px; }
.bar-chart { display:flex; align-items:flex-end; gap:10px; height:120px; }
.bar-wrap { flex:1; display:flex; flex-direction:column; align-items:center; gap:6px; height:100%; justify-content:flex-end; }
.bar { width:100%; border-radius:6px 6px 0 0; min-height:4px; }
.bar-lbl { font-size:0.65rem; color:var(--muted); }
.donut-wrap { display:flex; align-items:center; gap:22px; flex-wrap:wrap; }
.donut-legend { font-size:0.78rem; display:flex; flex-direction:column; gap:9px; }
.legend-item { display:flex; align-items:center; gap:8px; }
.legend-dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; }
.legend-name { color:var(--muted); }
.legend-val { font-weight:700; color:var(--text); margin-left:auto; padding-left:14px; }

.section-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px; }
.section-title { font-size:0.95rem; font-weight:700; }
.btn-primary { display:inline-flex; align-items:center; gap:7px; padding:10px 20px; border-radius:12px; background:linear-gradient(135deg,var(--magenta),#b5005e); color:#fff; font-size:0.82rem; font-weight:700; border:none; cursor:pointer; text-decoration:none; }

.filter-bar { display:flex; gap:8px; margin-bottom:18px; flex-wrap:wrap; }
.search-input { padding:9px 18px; background:var(--card); border:1px solid var(--border); border-radius:22px; color:var(--text); font-size:0.85rem; font-family:inherit; min-width:210px; outline:none; }
.filter-btn { padding:8px 18px; border-radius:22px; border:1px solid var(--border); background:var(--card); color:var(--muted); cursor:pointer; font-size:0.8rem; font-family:inherit; }
.filter-btn:hover, .filter-btn.active { background:var(--cyan); color:#0d0118; font-weight:700; border-color:var(--cyan); }
[data-theme="light"] .filter-btn:hover, [data-theme="light"] .filter-btn.active { color:#fff; background:#007fa1; border-color:#007fa1; }

.card-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:16px; }
.trx-card { background:var(--card); border:1px solid var(--border); border-radius:18px; padding:20px; }
.trx-card-top { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:13px; gap:8px; }
.trx-name { font-weight:700; font-size:1rem; }
.trx-phone { color:var(--muted); font-size:0.74rem; margin-top:3px; }
.badge { padding:4px 12px; border-radius:22px; font-size:0.68rem; font-weight:700; white-space:nowrap; }
.badge-baru { background:rgba(255,45,143,0.18); color:var(--magenta); border:1px solid rgba(255,45,143,0.38); }
.badge-proses { background:rgba(245,197,66,0.15); color:var(--gold); border:1px solid rgba(245,197,66,0.32); }
.badge-selesai { background:rgba(46,204,113,0.15); color:var(--green); border:1px solid rgba(46,204,113,0.32); }
.trx-meta { display:flex; flex-direction:column; gap:4px; margin-bottom:12px; font-size:0.8rem; color:var(--muted); }
.trx-price { font-size:1.05rem; font-weight:800; color:var(--cyan); margin-bottom:14px; }
[data-theme="light"] .trx-price { color: #007fa1; }
.trx-actions { display:flex; justify-content:flex-end; gap:14px; border-top:1px solid var(--border); padding-top:13px; }
.action-link { color:var(--muted); font-size:0.78rem; text-decoration:none; }
.action-link:hover { color:var(--cyan); }
[data-theme="light"] .action-link:hover { color: #007fa1; }
.action-link.danger:hover { color:var(--magenta); }
.empty-state { text-align:center; padding:50px 20px; color:var(--muted); grid-column:1/-1; }
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
  <div class="hero">
    <h1>Selamat Datang, <em><?= htmlspecialchars($user_nama) ?></em></h1>
    <p>Berikut ringkasan aktivitas Laundry Serabut hari ini · <?= date('l, j F Y') ?></p>
  </div>

  <!-- Stats bersama: semua role lihat ini -->
  <div class="stats-grid">
    <div class="stat-card" style="--ac:var(--cyan)">
      <div class="stat-value"><?= $jml_total ?></div>
      <div class="stat-label">Total Transaksi</div>
    </div>
    <div class="stat-card" style="--ac:var(--magenta)">
      <div class="stat-value"><?= $jml_baru ?></div>
      <div class="stat-label">Baru Masuk</div>
    </div>
    <div class="stat-card" style="--ac:var(--gold)">
      <div class="stat-value"><?= $jml_proses ?></div>
      <div class="stat-label">Sedang Diproses</div>
    </div>
    <div class="stat-card" style="--ac:var(--green)">
      <div class="stat-value"><?= $jml_selesai ?></div>
      <div class="stat-label">Selesai</div>
    </div>
  </div>

  <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Admin') : ?>

  <!-- Divider label Admin -->
  <div style="display:flex;align-items:center;gap:14px;margin:28px 0 16px;">
    <span style="font-size:0.68rem;font-weight:800;letter-spacing:2px;text-transform:uppercase;color:var(--muted);white-space:nowrap;">Ringkasan Keuangan</span>
    <div style="flex:1;height:1px;background:var(--border);"></div>
    <a href="laporan.php" style="font-size:0.72rem;font-weight:700;color:var(--cyan);text-decoration:none;white-space:nowrap;">Lihat Laporan →</a>
  </div>

  <!-- Baris 1: Pendapatan hari ini & bulan -->
  <div class="stats-grid">
    <div class="stat-card" style="--ac:#00D9F5">
      <div class="stat-value small">Rp <?= number_format($pendapatan_hari, 0, ',', '.') ?></div>
      <div class="stat-label">Pendapatan Hari Ini</div>
      <div style="font-size:0.7rem;color:var(--muted);margin-top:6px;"><?= $trx_hari_ini ?> transaksi masuk</div>
    </div>
    <div class="stat-card" style="--ac:#cc88ff">
      <div class="stat-value small">Rp <?= number_format($pendapatan_bulan, 0, ',', '.') ?></div>
      <div class="stat-label">Pendapatan Bulan Ini</div>
      <div style="font-size:0.7rem;color:var(--muted);margin-top:6px;">Pengeluaran: Rp <?= number_format($pengeluaran_bulan, 0, ',', '.') ?></div>
    </div>
    <div class="stat-card" style="--ac:#ff9a60">
      <div class="stat-value small">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
      <div class="stat-label">Total Omset (All-time)</div>
      <div style="font-size:0.7rem;color:var(--muted);margin-top:6px;">Rata-rata: Rp <?= number_format($avg_transaksi, 0, ',', '.') ?>/trx</div>
    </div>
  </div>

  <!-- Baris 2: Pengeluaran, Laba, Margin, Info -->
  <div class="stats-grid" style="margin-top:14px;">
    <div class="stat-card" style="--ac:var(--magenta)">
      <div class="stat-value small">Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></div>
      <div class="stat-label">Total Pengeluaran Ops</div>
      <div style="font-size:0.7rem;color:var(--muted);margin-top:6px;">Bulan ini: Rp <?= number_format($pengeluaran_bulan, 0, ',', '.') ?></div>
    </div>
    <div class="stat-card" style="--ac:var(--green)">
      <div class="stat-value small" style="color:<?= $laba_bersih >= 0 ? 'var(--green)' : 'var(--magenta)' ?>">
        Rp <?= number_format(abs($laba_bersih), 0, ',', '.') ?>
      </div>
      <div class="stat-label">Laba Bersih (All-time)</div>
      <div style="font-size:0.7rem;color:var(--muted);margin-top:6px;">Bulan ini: Rp <?= number_format($laba_bulan, 0, ',', '.') ?></div>
    </div>
    <div class="stat-card" style="--ac:#f5c542">
      <div class="stat-value" style="color:#f5c542"><?= $profit_margin ?>%</div>
      <div class="stat-label">Profit Margin</div>
      <div style="font-size:0.7rem;color:var(--muted);margin-top:6px;"><?= $jml_pelanggan ?> pelanggan · <?= $jml_paket ?> paket aktif</div>
    </div>
  </div>

  <?php endif; ?>

  <div class="charts-grid">
    <div class="chart-card">
      <div class="chart-title">Transaksi 7 Hari Terakhir</div>
      <div class="bar-chart">
        <?php foreach ($hari_jml as $i => $j):
          $pct = $maxJml > 0 ? round(($j / $maxJml) * 90) + 10 : 10;
          $isToday = $i === 6;
        ?>
        <div class="bar-wrap">
          <div class="bar" style="height:<?= $pct ?>%;background:<?= $isToday ? 'linear-gradient(180deg,#00D9F5,#0097ab)' : 'rgba(255,45,143,0.35)' ?>" title="<?= $j ?> transaksi"></div>
          <div class="bar-lbl"><?= $hari_label[$i] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="chart-card">
      <div class="chart-title">Distribusi Status</div>
      <div class="donut-wrap">
        <svg width="160" height="160" viewBox="0 0 160 160">
          <circle cx="80" cy="80" r="70" fill="none" stroke="rgba(255,255,255,0.06)" stroke-width="20"/>
          <circle cx="80" cy="80" r="70" fill="none" stroke="var(--magenta)" stroke-width="20"
                  stroke-dasharray="<?= $lenBaru ?> <?= $circ ?>" stroke-dashoffset="0" transform="rotate(-90 80 80)"/>
          <circle cx="80" cy="80" r="70" fill="none" stroke="var(--gold)" stroke-width="20"
                  stroke-dasharray="<?= $lenProses ?> <?= $circ ?>" stroke-dashoffset="<?= -$offProses ?>" transform="rotate(-90 80 80)"/>
          <circle cx="80" cy="80" r="70" fill="none" stroke="var(--green)" stroke-width="20"
                  stroke-dasharray="<?= $lenSelesai ?> <?= $circ ?>" stroke-dashoffset="<?= -$offSelesai ?>" transform="rotate(-90 80 80)"/>
          <text x="80" y="86" text-anchor="middle" font-size="26" font-weight="800" fill="var(--text)"><?= $jml_total ?></text>
        </svg>
        <div class="donut-legend">
          <div class="legend-item"><span class="legend-dot" style="background:var(--magenta)"></span><span class="legend-name">Baru</span><span class="legend-val"><?= $jml_baru ?></span></div>
          <div class="legend-item"><span class="legend-dot" style="background:var(--gold)"></span><span class="legend-name">Proses</span><span class="legend-val"><?= $jml_proses ?></span></div>
          <div class="legend-item"><span class="legend-dot" style="background:var(--green)"></span><span class="legend-name">Selesai</span><span class="legend-val"><?= $jml_selesai ?></span></div>
        </div>
      </div>
    </div>
  </div>

  <div class="section-header">
    <div class="section-title">Transaksi Terkini</div>
    <a href="tambah.php" class="btn-primary">Transaksi Baru</a>
  </div>

  <div class="filter-bar">
    <input class="search-input" type="text" id="searchInput" placeholder="Cari nama pelanggan..." oninput="applyFilter()">
    <button class="filter-btn active" data-st="Semua" onclick="setFilter('Semua',this)">Semua</button>
    <button class="filter-btn" data-st="Baru" onclick="setFilter('Baru',this)">Baru</button>
    <button class="filter-btn" data-st="Proses" onclick="setFilter('Proses',this)">Proses</button>
    <button class="filter-btn" data-st="Selesai" onclick="setFilter('Selesai',this)">Selesai</button>
  </div>

  <div class="card-grid" id="cardGrid">
    <?php if (empty($list_pelanggan)): ?>
      <div class="empty-state"><p>Belum ada data pelanggan.</p></div>
    <?php else: foreach ($list_pelanggan as $row):
        $status = $row['status'] ?? 'Baru';
    ?>
      <div class="trx-card" data-nama="<?= strtolower(htmlspecialchars($row['nama'])) ?>" data-status="<?= htmlspecialchars($status) ?>">
        <div class="trx-card-top">
          <div>
            <div class="trx-name"><?= htmlspecialchars($row['nama']) ?></div>
            <div class="trx-phone"><?= htmlspecialchars($row['telepon']) ?></div>
          </div>
          <span class="badge <?= badge_class($status) ?>"><?= htmlspecialchars($status) ?></span>
        </div>
        <div class="trx-meta">
          <div>Berat: <?= htmlspecialchars($row['berat']) ?> kg</div>
          <div>Layanan: <?= htmlspecialchars($row['nama_paket'] ?? 'Layanan tidak ditemukan') ?></div>
          <div>Jadwal: <?= htmlspecialchars($row['tanggal_masuk']) ?> s/d <?= htmlspecialchars($row['tanggal_keluar']) ?></div>
        </div>
        <div class="trx-price">Rp <?= number_format($row['harga']) ?></div>
        <div class="trx-actions">
          <a class="action-link" href="ubah.php?id=<?= urlencode($row['id_pelanggan']) ?>">Ubah</a>
          <a class="action-link danger" href="proses-hapus.php?id=<?= urlencode($row['id_pelanggan']) ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</main>

<script>
let currentFilter = 'Semua';
function setFilter(st, btn) {
  currentFilter = st;
  document.querySelectorAll('.filter-bar .filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  applyFilter();
}
function applyFilter() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  document.querySelectorAll('#cardGrid .trx-card').forEach(c => {
    const sm = currentFilter === 'Semua' || c.dataset.status === currentFilter;
    const nm = c.dataset.nama.includes(q);
    c.style.display = (sm && nm) ? '' : 'none';
  });
}
</script>
</body>
</html>