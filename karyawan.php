<?php
error_reporting(E_ALL); ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'auth.php';
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    echo "<script>alert('Akses ditolak!'); window.location.href='index.php';</script>";
    exit();
}

// --- PROSES TAMBAH ---
if (isset($_POST['tambah_karyawan'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $password_secure = md5($_POST['password']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);
    
    $cek_user = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.location.href='karyawan.php';</script>";
        exit();
    }
    
    mysqli_query($conn, "INSERT INTO user (username, password, nama, role) VALUES ('$username', '$password_secure', '$nama', '$role')");
    echo "<script>window.location.href='karyawan.php';</script>";
    exit();
}

// --- PROSES HAPUS ---
if (isset($_GET['hapus'])) {
    $id_user = mysqli_real_escape_string($conn, $_GET['hapus']);
    if (isset($_SESSION['username']) && $_SESSION['username'] === $id_user) {
        echo "<script>alert('Gagal! Tidak bisa hapus akun sendiri.'); window.location.href='karyawan.php';</script>";
        exit();
    }
    mysqli_query($conn, "DELETE FROM user WHERE username = '$id_user'");
    echo "<script>window.location.href='karyawan.php';</script>";
    exit();
}

$query = mysqli_query($conn, "SELECT username, nama, role FROM user ORDER BY role ASC, nama ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karyawan | Laundry Serabut</title>
    <style>
        :root { 
            --bg: #0d0118; --cyan: #00D9F5; --magenta: #FF2D8F; --sidebar-w: 260px; 
            --card: rgba(255, 255, 255, 0.04); --border: rgba(255, 255, 255, 0.08);
            --text: #f0eaf8; --muted: rgba(240, 234, 248, 0.45);
        }
        [data-theme="light"] { 
            --bg: #f5f6fa; --card: #ffffff; --border: rgba(0,0,0,0.1); 
            --text: #120322; --muted: #666;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background-color: var(--bg); color: var(--text); font-family: 'Segoe UI', Tahoma, sans-serif; transition: 0.3s; }
        
        .main-content { margin-left: var(--sidebar-w); padding: 40px; min-height: 100vh; }
        @media (max-width: 880px) { .main-content { margin-left: 0; padding: 20px; } }

        .header-section { margin-bottom: 30px; }
        .header-section h1 { font-size: 1.6rem; font-weight: 800; margin-bottom: 5px; }

        .form-container { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 24px; margin-bottom: 30px; }
        .form-row { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; }
        input, select { width: 100%; padding: 12px; background: var(--bg); border: 1px solid var(--border); border-radius: 8px; color: var(--text); }
        .btn-submit { padding: 12px; background: var(--cyan); border: none; border-radius: 8px; font-weight: 700; cursor: pointer; color: #000; }

        .table-container { background: var(--card); padding: 24px; border-radius: 20px; border: 1px solid var(--border); }
        .laundry-table { width: 100%; border-collapse: collapse; }
        .laundry-table th { padding: 16px; color: var(--cyan); text-transform: uppercase; font-size: 0.75rem; border-bottom: 1px solid var(--border); text-align: left; }
        .laundry-table td { padding: 16px; border-bottom: 1px solid var(--border); }
        .btn-delete { padding: 6px 12px; border-radius: 6px; text-decoration: none; color: var(--magenta); border: 1px solid var(--magenta); font-size: 0.8rem; }
        
        @media (max-width: 880px) {
            .form-row { grid-template-columns: 1fr; gap: 10px; }
            .laundry-table, thead, tbody, td, tr { display: block; }
            thead { display: none; }
            tr { background: var(--card); border-radius: 12px; padding: 16px; margin-bottom: 15px; border: 1px solid var(--border); }
            td { display: flex; justify-content: space-between; border: none; padding: 8px 0; }
            td::before { content: attr(data-label); font-weight: bold; color: var(--cyan); }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <main class="main-content">
        <div class="header-section">
            <h1>Karyawan / Pengguna</h1>
            <p>Manajemen hak akses sistem.</p>
        </div>

        <div class="form-container">
            <form action="karyawan.php" method="POST">
                <input type="hidden" name="tambah_karyawan" value="1">
                <div class="form-row">
                    <input type="text" name="nama" placeholder="Nama Lengkap" required>
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <select name="role"><option value="Staff">Staff</option><option value="Admin">Admin</option></select>
                    <button type="submit" class="btn-submit">Tambah</button>
                </div>
            </form>
        </div>

        <div class="table-container">
            <table class="laundry-table">
                <thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td data-label="Nama"><?= htmlspecialchars($row['nama']); ?></td>
                        <td data-label="Username"><?= htmlspecialchars($row['username']); ?></td>
                        <td data-label="Role"><?= htmlspecialchars($row['role']); ?></td>
                        <td data-label="Aksi"><a href="karyawan.php?hapus=<?= urlencode($row['username']); ?>" class="btn-delete" onclick="return confirm('Hapus user?')">Hapus</a></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>