<?php
session_start();
// Kalau sudah login, langsung lempar ke dashboard
if (!empty($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Laundry Serabut</title>
    <style>
        :root { --bg: #120322; --neon-magenta: #FF2D8F; --neon-cyan: #00D9F5; }
        body {
            margin: 0; background: var(--bg); color: white; font-family: 'Segoe UI', sans-serif;
            background-image: radial-gradient(circle at 10% 20%, rgba(255, 45, 143, 0.15) 0%, transparent 40%), linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 50px 50px; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center;
        }
        h1 { color: var(--neon-cyan); text-transform: uppercase; letter-spacing: 3px; margin-bottom: 5px; text-shadow: 0 0 20px var(--neon-cyan); }
        .subtitle { color: rgba(255,255,255,0.5); margin-bottom: 30px; font-size: 0.85rem; letter-spacing: 2px; }
        .container {
            width: 100%; max-width: 380px; padding: 40px; border-radius: 30px;
            background: rgba(18, 3, 34, 0.8); backdrop-filter: blur(20px);
            border: 1px solid var(--neon-cyan); box-shadow: 0 0 40px rgba(0, 217, 245, 0.2);
            box-sizing: border-box;
        }
        .input-group { margin-bottom: 20px; }
        label { font-size: 0.7rem; color: var(--neon-cyan); display:block; margin-bottom: 6px; letter-spacing: 1px; }
        input {
            width: 100%; padding: 15px; border-radius: 15px; background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.2); color: white; font-size: 1rem; box-sizing: border-box;
        }
        button {
            width: 100%; padding: 16px; border-radius: 15px; border: none; font-weight: bold; cursor: pointer;
            background: var(--neon-cyan); color: #120322; box-shadow: 0 0 15px var(--neon-cyan); font-size: 1rem; margin-top: 10px;
        }
        .alert {
            background: rgba(255, 45, 143, 0.15); border: 1px solid var(--neon-magenta); color: #ffb3da;
            padding: 12px 15px; border-radius: 12px; font-size: 0.85rem; margin-bottom: 20px; text-align: center;
        }
        .logo { font-size: 3rem; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div style="text-align:center;">
        <div class="logo">🧺</div>
        <h1>Laundry Serabut</h1>
        <div class="subtitle">SISTEM MANAJEMEN LAUNDRY</div>
    </div>

    <div class="container">
        <?php if ($error === '1') { ?>
            <div class="alert">⚠️ Username atau password salah.</div>
        <?php } elseif ($error === '2') { ?>
            <div class="alert">🚫 Akses ditolak. Hanya Admin yang dapat masuk.</div>
        <?php } ?>

        <form action="proses-login.php" method="POST">
            <div class="input-group">
                <label>USERNAME</label>
                <input type="text" name="username" placeholder="Masukkan username..." required autofocus>
            </div>
            <div class="input-group">
                <label>PASSWORD</label>
                <input type="password" name="password" placeholder="Masukkan password..." required>
            </div>
            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>