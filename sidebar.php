<?php
// sidebar.php - komponen navigasi vertikal
// Wajib di-include SETELAH auth.php (butuh $user_nama & $user_role)
$halaman_ini = basename($_SERVER['PHP_SELF']);
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'Admin');

function menu_aktif($file, $halaman_ini) {
    return $halaman_ini === $file ? 'active' : '';
}
?>
<style>
    :root { 
        --bg: #120322; 
        --neon-magenta: #FF2D8F; 
        --neon-cyan: #00D9F5; 
        --sidebar-w: 260px; 
        --card: rgba(255, 255, 255, 0.04); 
        --border: rgba(255, 255, 255, 0.08);
        --text: #f0eaf8; 
        --muted: rgba(240, 234, 248, 0.45);
    }
    
    /* === ATURAN WARNA UNTUK LIGHT MODE === */
    [data-theme="light"] {
        --bg: #f5f6fa;
        --card: #ffffff;
        --border: rgba(12, 3, 34, 0.08);
        --text: #120322;
        --muted: rgba(18, 3, 34, 0.55);
    }

    * { box-sizing: border-box; }

    html, body { 
        min-height: 100%; 
        background-color: var(--bg); 
        color: var(--text); 
        font-family: 'Segoe UI', sans-serif; 
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .sidebar {
        width: var(--sidebar-w); flex-shrink: 0; position: fixed; top: 0; left: 0; height: 100vh;
        background: rgba(13, 2, 26, 0.95); backdrop-filter: blur(20px);
        border-right: 1px solid rgba(0, 217, 245, 0.25);
        display: flex; flex-direction: column; z-index: 100; transition: left 0.3s ease, background 0.3s ease, border-color 0.3s ease;
    }
    [data-theme="light"] .sidebar {
        background: rgba(255, 255, 255, 0.95);
        border-right: 1px solid rgba(12, 3, 34, 0.1);
    }

    .sidebar-brand { padding: 28px 22px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--border); }
    .sidebar-brand .logo-icon { font-size: 1.8rem; }
    .sidebar-brand .brand-text { line-height: 1.2; }
    .sidebar-brand .brand-text b { color: var(--neon-cyan); letter-spacing: 1px; text-shadow: 0 0 12px rgba(0,217,245,0.6); }
    [data-theme="light"] .sidebar-brand .brand-text b { color: #007fa1; text-shadow: none; }
    .sidebar-brand .brand-text span { font-size: 0.68rem; color: var(--muted); letter-spacing: 1px; }

    .sidebar-section-label { padding: 18px 22px 8px; font-size: 0.8rem; font-weight: 700; letter-spacing: 1.5px; color: var(--muted); text-transform: uppercase; }
    .sidebar-nav { flex: 1; overflow-y: auto; padding-bottom: 10px; }

    .nav-item {
        display: flex; align-items: center; gap: 14px; padding: 12px 22px; margin: 2px 12px; border-radius: 14px;
        color: var(--muted); text-decoration: none; font-size: 0.92rem; transition: 0.2s;
    }
    .nav-item:hover { background: rgba(0, 217, 245, 0.08); color: var(--text); }
    [data-theme="light"] .nav-item:hover { background: rgba(0, 217, 245, 0.15); }
    
    .nav-item.active { 
        background: linear-gradient(90deg, rgba(0,217,245,0.18), rgba(0,217,245,0.02)); 
        color: var(--neon-cyan); 
        border: 1px solid rgba(0,217,245,0.3); 
        font-weight: 600; 
    }
    [data-theme="light"] .nav-item.active {
        background: linear-gradient(90deg, rgba(0, 217, 245, 0.15), rgba(0, 217, 245, 0.02));
        color: #007fa1;
        border-color: rgba(0, 217, 245, 0.4);
    }

    /* Gaya Desain Tombol Switcher Tema */
    .theme-toggle-btn {
        display: flex; align-items: center; justify-content: center; width: calc(100% - 24px); 
        padding: 10px; margin: 8px 12px; border-radius: 12px;
        background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border);
        color: var(--text); font-family: inherit; font-size: 0.82rem; font-weight: 600;
        cursor: pointer; transition: 0.2s;
    }
    .theme-toggle-btn:hover { background: rgba(0, 217, 245, 0.1); border-color: var(--neon-cyan); }
    [data-theme="light"] .theme-toggle-btn { background: rgba(12, 3, 34, 0.05); }

    .sidebar-user { border-top: 1px solid var(--border); padding: 16px 22px; }
    .user-card { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
    .user-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--neon-magenta), var(--neon-cyan)); display: flex; align-items: center; justify-content: center; font-weight: bold; color: #120322; flex-shrink: 0; }
    .user-info { line-height: 1.3; overflow: hidden; }
    .user-info .u-name { font-size: 0.85rem; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .user-info .u-role { font-size: 0.68rem; color: var(--neon-cyan); letter-spacing: 0.5px; }
    [data-theme="light"] .user-info .u-role { color: #007fa1; }

    .btn-logout {
        display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 10px; border-radius: 12px;
        background: transparent; border: 1px solid var(--neon-magenta); color: var(--neon-magenta); text-decoration: none; font-size: 0.82rem; transition: 0.2s;
    }
    .btn-logout:hover { background: var(--neon-magenta); color: #fff; }

    .topbar-mobile { display: none; align-items: center; gap: 14px; padding: 16px 20px; background: rgba(13, 2, 26, 0.95); border-bottom: 1px solid rgba(0,217,245,0.2); position: sticky; top: 0; z-index: 90; transition: background 0.3s; }
    [data-theme="light"] .topbar-mobile { background: #ffffff; border-bottom: 1px solid rgba(12, 3, 34, 0.1); }
    
    .topbar-mobile .hamburger { background: none; border: 1px solid var(--neon-cyan); color: var(--neon-cyan); width: 38px; height: 38px; border-radius: 10px; font-size: 1.1rem; cursor: pointer; }
    [data-theme="light"] .topbar-mobile .hamburger { border-color: #007fa1; color: #007fa1; }
    [data-theme="light"] .topbar-mobile .brand-text b { color: #120322; }

    .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 95; }
    .sidebar-overlay.show { display: block; }

    /* Sinkronisasi warna item select option global */
    select option {
        background-color: #120322;
        color: #fff;
    }
    [data-theme="light"] select option {
        background-color: #ffffff;
        color: #120322;
    }

    @media (max-width: 880px) {
        .sidebar { left: -100%; }
        .sidebar.show { left: 0; }
        .topbar-mobile { display: flex; }
    }
</style>

<div class="topbar-mobile">
    <button class="hamburger" onclick="toggleSidebar()">☰</button>
    <div class="brand-text"><b>🧺 LAUNDRY SERABUT</b></div>
</div>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="mainSidebar">
    <div class="sidebar-brand">
        <div class="logo-icon">🧺</div>
        <div class="brand-text">
            <b>LAUNDRY SERABUT</b><br>
            <span>SISTEM MANAJEMEN</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Utama</div>
        <a href="index.php" class="nav-item <?= menu_aktif('index.php', $halaman_ini) ?>">
            Dashboard
        </a>
        <a href="tambah.php" class="nav-item <?= menu_aktif('tambah.php', $halaman_ini) ?>">
            Transaksi Baru
        </a>
        <a href="status-cucian.php" class="nav-item <?= menu_aktif('status-cucian.php', $halaman_ini) ?>">
            Status Cucian
        </a>

        <div class="sidebar-section-label">Data Master</div>
        <a href="pelanggan.php" class="nav-item <?= menu_aktif('pelanggan.php', $halaman_ini) ?>">
            Data Pelanggan
        </a>
        <a href="layanan.php" class="nav-item <?= menu_aktif('layanan.php', $halaman_ini) ?>">
            Paket & Layanan
        </a>
        <?php if ($is_admin) { ?>
        <a href="karyawan.php" class="nav-item <?= menu_aktif('karyawan.php', $halaman_ini) ?>">
            Karyawan / Pengguna
        </a>
        <?php } ?>

        <?php if ($is_admin) { ?>
        <div class="sidebar-section-label">Keuangan</div>
        <a href="pengeluaran.php" class="nav-item <?= menu_aktif('pengeluaran.php', $halaman_ini) ?>">
            Pengeluaran
        </a>
        <a href="laporan.php" class="nav-item <?= menu_aktif('laporan.php', $halaman_ini) ?>">
            Laporan Keuangan
        </a>
        <?php } ?>
        
        <button type="button" class="theme-toggle-btn" id="themeToggle">Mode Terang</button>
    </nav>

    <div class="sidebar-user">
        <div class="user-card">
            <div class="user-avatar"><?= strtoupper(substr($user_nama ?? 'A', 0, 1)) ?></div>
            <div class="user-info">
                <div class="u-name"><?= htmlspecialchars($user_nama ?? 'Administrator') ?></div>
                <div class="u-role"><?= htmlspecialchars($user_role ?? 'Admin') ?></div>
            </div>
        </div>
        <a href="logout.php" class="btn-logout" onclick="return confirm('Keluar dari sistem?')">Keluar</a>
    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('mainSidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }

    // --- SCRIPT UTAMA LIGHT / DARK MODE SINKRON LOCALSTORAGE ---
    const themeToggle = document.getElementById('themeToggle');
    const savedTheme = localStorage.getItem('theme') ? localStorage.getItem('theme') : null;

    if (savedTheme) {
        document.documentElement.setAttribute('data-theme', savedTheme);
        if (savedTheme === 'light') {
            themeToggle.textContent = 'Mode Gelap';
        }
    }

    themeToggle.addEventListener('click', () => {
        let currentTheme = document.documentElement.getAttribute('data-theme');
        
        if (currentTheme === 'light') {
            document.documentElement.removeAttribute('data-theme');
            localStorage.setItem('theme', 'dark');
            themeToggle.textContent = 'Mode Terang';
        } else {
            document.documentElement.setAttribute('data-theme', 'light');
            localStorage.setItem('theme', 'light');
            themeToggle.textContent = 'Mode Gelap';
        }
    });
</script>