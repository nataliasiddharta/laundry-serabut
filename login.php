<?php
session_start();
if (!empty($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Laundry Serabut</title>
</head>
<body style="margin:0; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; font-family:'Segoe UI',sans-serif; background-color:var(--bg); color:var(--text); transition:background-color 0.3s ease, color 0.3s ease; position:relative;">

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
        --input-bg: rgba(255,255,255,0.05);
        --input-border: rgba(255,255,255,0.15);
        --shadow-cyan: rgba(0,217,245,0.25);
        --shadow-glow: rgba(0,217,245,0.12);
        --label: rgba(0,217,245,0.85);
        --btn-text: #0d0118;
        --alert-bg: rgba(255,45,143,0.12);
        --alert-border: rgba(255,45,143,0.4);
        --alert-text: #ffb3da;
    }
    [data-theme="light"] {
        --bg: #f5f6fa;
        --cyan: #007fa1;
        --magenta: #FF2D8F;
        --card: #ffffff;
        --border: rgba(12,3,34,0.08);
        --text: #120322;
        --muted: rgba(18,3,34,0.55);
        --input-bg: #f0f4f8;
        --input-border: rgba(12,3,34,0.15);
        --shadow-cyan: rgba(0,127,161,0.2);
        --shadow-glow: rgba(0,127,161,0.08);
        --label: #007fa1;
        --btn-text: #ffffff;
        --alert-bg: rgba(255,45,143,0.08);
        --alert-border: rgba(255,45,143,0.3);
        --alert-text: #c0005a;
    }
</style>

<!-- Ambient background glow -->
<div style="position:fixed; inset:0; background:radial-gradient(ellipse at 15% 10%, rgba(255,45,143,0.13) 0%, transparent 45%), radial-gradient(ellipse at 85% 85%, rgba(0,217,245,0.09) 0%, transparent 45%); pointer-events:none; z-index:0;"></div>

<!-- Theme Toggle Button -->
<button
    onclick="toggleTheme()"
    id="themeToggleBtn"
    style="position:fixed; top:20px; right:20px; z-index:100; padding:7px 14px; border-radius:20px; border:1px solid var(--border); background:var(--card); color:var(--cyan); font-size:0.65rem; font-weight:800; font-family:'Segoe UI',sans-serif; letter-spacing:1.2px; cursor:pointer; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 12px var(--shadow-glow); transition:background 0.3s, border-color 0.3s, box-shadow 0.3s;"
    title="Ganti Tema"
>🌙</button>

<!-- Login Card -->
<div style="position:relative; z-index:1; width:100%; max-width:400px; padding:16px; box-sizing:border-box;">

    <!-- Logo & Title -->
    <div style="text-align:center; margin-bottom:28px;">
        <div style="font-size:3rem; line-height:1; margin-bottom:12px;">🧺</div>
        <h1 style="margin:0; font-size:1.7rem; font-weight:800; color:var(--cyan); text-transform:uppercase; letter-spacing:3px; text-shadow:0 0 20px var(--shadow-cyan);">Laundry Serabut</h1>
        <p style="margin:6px 0 0; font-size:0.72rem; color:var(--muted); letter-spacing:2px; text-transform:uppercase; font-weight:600;">Sistem Manajemen Laundry</p>
    </div>

    <!-- Card -->
    <div style="background:var(--card); border:1px solid var(--border); border-radius:24px; padding:36px 32px; box-shadow:0 0 40px var(--shadow-glow); backdrop-filter:blur(20px);">

        <?php if ($error === '1'): ?>
        <div style="background:var(--alert-bg); border:1px solid var(--alert-border); color:var(--alert-text); padding:12px 16px; border-radius:12px; font-size:0.82rem; margin-bottom:22px; text-align:center; font-weight:600;">
            ⚠️ Username atau password salah.
        </div>
        <?php endif; ?>

        <form action="proses-login.php" method="POST" style="display:flex; flex-direction:column; gap:20px;">

            <!-- Username -->
            <div>
                <label style="display:block; font-size:0.68rem; font-weight:700; color:var(--label); letter-spacing:1.2px; text-transform:uppercase; margin-bottom:8px;">Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username..."
                    required
                    autofocus
                    style="width:100%; padding:14px 18px; border-radius:14px; background:var(--input-bg); border:1px solid var(--input-border); color:var(--text); font-size:0.9rem; font-family:'Segoe UI',sans-serif; box-sizing:border-box; outline:none; transition:border-color 0.2s, box-shadow 0.2s;"
                    onfocus="this.style.borderColor='var(--cyan)'; this.style.boxShadow='0 0 0 3px var(--shadow-glow)';"
                    onblur="this.style.borderColor='var(--input-border)'; this.style.boxShadow='none';"
                >
            </div>

            <!-- Password -->
            <div>
                <label style="display:block; font-size:0.68rem; font-weight:700; color:var(--label); letter-spacing:1.2px; text-transform:uppercase; margin-bottom:8px;">Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password..."
                    required
                    style="width:100%; padding:14px 18px; border-radius:14px; background:var(--input-bg); border:1px solid var(--input-border); color:var(--text); font-size:0.9rem; font-family:'Segoe UI',sans-serif; box-sizing:border-box; outline:none; transition:border-color 0.2s, box-shadow 0.2s;"
                    onfocus="this.style.borderColor='var(--cyan)'; this.style.boxShadow='0 0 0 3px var(--shadow-glow)';"
                    onblur="this.style.borderColor='var(--input-border)'; this.style.boxShadow='none';"
                >
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                style="width:100%; padding:15px; border-radius:14px; border:none; background:var(--cyan); color:var(--btn-text); font-size:0.92rem; font-weight:800; font-family:'Segoe UI',sans-serif; cursor:pointer; letter-spacing:0.5px; box-shadow:0 0 18px var(--shadow-cyan); transition:opacity 0.2s, transform 0.1s;"
                onmouseover="this.style.opacity='0.88';"
                onmouseout="this.style.opacity='1';"
                onmousedown="this.style.transform='scale(0.98)';"
                onmouseup="this.style.transform='scale(1)';"
            >Masuk →</button>

        </form>
    </div>

    <!-- Footer -->
    <p style="text-align:center; margin-top:20px; font-size:0.72rem; color:var(--muted);">© <?= date('Y') ?> Laundry Serabut. All rights reserved.</p>
</div>

<script>
    // Inisialisasi tema dari localStorage
    const savedTheme = localStorage.getItem('ls_theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateIcon(savedTheme);

    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('ls_theme', next);
        updateIcon(next);
    }

    function updateIcon(theme) {
        const btn = document.getElementById('themeToggleBtn');
        if (btn) btn.textContent = theme === 'dark' ? 'LIGHT' : 'DARK';
    }
</script>
</body>
</html>