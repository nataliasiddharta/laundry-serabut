<?php
session_start();
$_SESSION = [];
session_destroy();
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout | Laundry Serabut</title>
    <meta http-equiv="refresh" content="3;url=login.php">
</head>
<body style="margin:0; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; font-family:'Segoe UI',sans-serif; background-color:var(--bg); color:var(--text); transition:background-color 0.3s ease, color 0.3s ease;">

<!-- CSS Variables & Theme -->
<style>
    :root, [data-theme="dark"] {
        --bg: #0d0118;
        --cyan: #00D9F5;
        --magenta: #FF2D8F;
        --card: rgba(255,255,255,0.04);
        --border: rgba(255,255,255,0.08);
        --text: #f0eaf8;
        --muted: rgba(240,234,248,0.45);
        --shadow-cyan: rgba(0,217,245,0.25);
        --shadow-glow: rgba(0,217,245,0.10);
        --success-bg: rgba(46,204,113,0.10);
        --success-border: rgba(46,204,113,0.3);
        --success-text: #2ecc71;
    }
    [data-theme="light"] {
        --bg: #f5f6fa;
        --cyan: #007fa1;
        --magenta: #FF2D8F;
        --card: #ffffff;
        --border: rgba(12,3,34,0.08);
        --text: #120322;
        --muted: rgba(18,3,34,0.55);
        --shadow-cyan: rgba(0,127,161,0.2);
        --shadow-glow: rgba(0,127,161,0.08);
        --success-bg: rgba(46,204,113,0.08);
        --success-border: rgba(46,204,113,0.28);
        --success-text: #1a9c52;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    @keyframes fadeIn {
        from { opacity:0; transform:translateY(16px); }
        to   { opacity:1; transform:translateY(0); }
    }
</style>

<!-- Ambient background glow -->
<div style="position:fixed; inset:0; background:radial-gradient(ellipse at 15% 10%, rgba(255,45,143,0.13) 0%, transparent 45%), radial-gradient(ellipse at 85% 85%, rgba(0,217,245,0.09) 0%, transparent 45%); pointer-events:none; z-index:0;"></div>

<!-- Logout Card -->
<div style="position:relative; z-index:1; width:100%; max-width:400px; padding:16px; box-sizing:border-box; animation:fadeIn 0.4s ease both;">

    <!-- Logo & Title -->
    <div style="text-align:center; margin-bottom:24px;">
        <div style="font-size:2.8rem; line-height:1; margin-bottom:10px;">🧺</div>
        <h1 style="margin:0; font-size:1.6rem; font-weight:800; color:var(--cyan); text-transform:uppercase; letter-spacing:3px; text-shadow:0 0 20px var(--shadow-cyan);">Laundry Serabut</h1>
        <p style="margin:6px 0 0; font-size:0.72rem; color:var(--muted); letter-spacing:2px; text-transform:uppercase; font-weight:600;">Sistem Manajemen Laundry</p>
    </div>

    <!-- Card -->
    <div style="background:var(--card); border:1px solid var(--border); border-radius:24px; padding:40px 32px; box-shadow:0 0 40px var(--shadow-glow); backdrop-filter:blur(20px); text-align:center;">

        <!-- Success icon -->
        <div style="width:64px; height:64px; border-radius:50%; background:var(--success-bg); border:1px solid var(--success-border); display:flex; align-items:center; justify-content:center; margin:0 auto 20px; font-size:1.8rem;">✓</div>

        <h2 style="margin:0 0 8px; font-size:1.25rem; font-weight:800; color:var(--text);">Berhasil Logout</h2>
        <p style="margin:0 0 28px; font-size:0.85rem; color:var(--muted); line-height:1.6;">Sesi Anda telah diakhiri dengan aman.<br>Terima kasih telah menggunakan Laundry Serabut.</p>

        <!-- Countdown + spinner -->
        <div style="display:flex; align-items:center; justify-content:center; gap:10px; margin-bottom:26px;">
            <div style="width:18px; height:18px; border-radius:50%; border:2.5px solid var(--border); border-top-color:var(--cyan); animation:spin 0.8s linear infinite;"></div>
            <span style="font-size:0.8rem; color:var(--muted);">Mengalihkan ke halaman login dalam <strong id="countdown" style="color:var(--cyan);">3</strong> detik...</span>
        </div>

        <!-- Manual redirect button -->
        <a
            href="login.php"
            style="display:inline-flex; align-items:center; gap:8px; padding:13px 28px; border-radius:14px; background:var(--cyan); color:#0d0118; font-size:0.88rem; font-weight:800; font-family:'Segoe UI',sans-serif; text-decoration:none; letter-spacing:0.3px; box-shadow:0 0 18px var(--shadow-cyan); transition:opacity 0.2s;"
            onmouseover="this.style.opacity='0.88';"
            onmouseout="this.style.opacity='1';"
        >Login Kembali →</a>

    </div>

    <!-- Footer -->
    <p style="text-align:center; margin-top:20px; font-size:0.72rem; color:var(--muted);">© <?= date('Y') ?> Laundry Serabut. All rights reserved.</p>
</div>

<script>
    // Sync theme dari localStorage sebelum render
    const savedTheme = localStorage.getItem('ls_theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);

    // Countdown timer
    let secs = 3;
    const el = document.getElementById('countdown');
    const timer = setInterval(() => {
        secs--;
        if (el) el.textContent = secs;
        if (secs <= 0) {
            clearInterval(timer);
            window.location.href = 'login.php';
        }
    }, 1000);
</script>
</body>
</html>