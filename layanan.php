<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'auth.php';
include 'koneksi.php';

// --- PROSES TAMBAH (CREATE) ---
if (isset($_POST['tambah_layanan'])) {
    $nama_paket = mysqli_real_escape_string($conn, $_POST['nama_paket']);
    // Harga murni diambil dari input hidden agar format titik tidak error
    $harga = (int)$_POST['harga']; 
    
    $insert = mysqli_query($conn, "INSERT INTO paket (nama_paket, harga) VALUES ('$nama_paket', '$harga')");
    
    if (!$insert) {
        die("Gagal menambah data! Error: " . mysqli_error($conn));
    }
    
    echo "<script>window.location.href='layanan.php';</script>";
    exit();
}

// --- PROSES HAPUS (DELETE) ---
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    
    $delete = mysqli_query($conn, "DELETE FROM paket WHERE id_layanan = '$id'");
    
    if (!$delete) {
        die("Gagal menghapus data! Error: " . mysqli_error($conn));
    }
    
    echo "<script>window.location.href='layanan.php';</script>";
    exit();
}

$query = mysqli_query($conn, "SELECT * FROM paket ORDER BY id_layanan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket & Layanan | Laundry Serabut</title>
    <style>
        :root { 
            --bg: #0d0118; --cyan: #00D9F5; --magenta: #FF2D8F; --sidebar-w: 260px; 
            --card: rgba(255, 255, 255, 0.04); --border: rgba(255, 255, 255, 0.08);
            --text: #f0eaf8; --muted: rgba(240, 234, 248, 0.45);
        }
        [data-theme="light"] { 
            --bg: #f5f6fa; --card: #ffffff; --border: rgba(12, 3, 34, 0.08); 
            --text: #120322; --muted: rgba(18, 3, 34, 0.55); 
        }
        * { box-sizing: border-box; }
        
        html, body { min-height: 100%; background-color: var(--bg); color: var(--text); font-family: 'Segoe UI', Tahoma, sans-serif; transition: 0.3s; }
        
        .main-content { margin-left: var(--sidebar-w); padding: 36px 32px 60px; }
        @media (max-width: 880px) { .main-content { margin-left: 0; padding: 24px 16px; } }

        .header-section { margin-bottom: 28px; }
        .form-container { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 24px; margin-bottom: 24px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr auto; gap: 16px; align-items: flex-end; }
        
        input { width: 100%; padding: 12px; background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 12px; color: var(--text); font-family: inherit; }
        [data-theme="light"] input { background: #f0f0f0; border-color: #ddd; }
        
        .btn-submit { padding: 12px 24px; border-radius: 12px; background: var(--cyan); color: #000; font-weight: 700; border: none; cursor: pointer; }

        .table-container { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 24px; }
        .laundry-table { width: 100%; border-collapse: collapse; }
        .laundry-table th { padding: 14px; color: var(--cyan); text-transform: uppercase; font-size: 0.75rem; border-bottom: 2px solid var(--border); text-align: left; }
        .laundry-table td { padding: 16px; border-bottom: 1px solid var(--border); }
        .btn-delete { padding: 6px 14px; border-radius: 8px; text-decoration: none; color: var(--magenta); border: 1px solid var(--magenta); font-size: 0.8rem; }
        
        @media (max-width: 880px) {
            .form-row { grid-template-columns: 1fr; }
            .laundry-table, thead, tbody, th, td, tr { display: block; }
            thead { display: none; }
            tr { background: var(--card); border-radius: 16px; padding: 16px; margin-bottom: 14px; border: 1px solid var(--border); }
            td { display: flex; justify-content: space-between; border: none; }
            td::before { content: attr(data-label); font-weight: 700; color: var(--cyan); }
            td:last-child { display: block; text-align: right; }
        }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <div class="header-section">
        <h1>Paket & Layanan</h1>
    </div>
    <div class="form-container">
        <form action="layanan.php" method="POST">
            <input type="hidden" name="tambah_layanan" value="1">
            <div class="form-row">
                <div class="form-group"><label>Nama Paket</label><input type="text" name="nama_paket" required></div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="text" name="harga_tampilan" id="inputHarga" required>
                    <input type="hidden" name="harga" id="hargaMurni">
                </div>
                <button type="submit" class="btn-submit">Tambah</button>
            </div>
        </form>
    </div>
    <div class="table-container">
        <table class="laundry-table">
            <thead><tr><th>No</th><th>Nama Layanan</th><th>Harga</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $no=1; while($row = mysqli_fetch_assoc($query)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td data-label="Nama Layanan"><?= htmlspecialchars($row['nama_paket']); ?></td>
                    <td data-label="Harga">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td data-label="Aksi"><a href="layanan.php?hapus=<?= $row['id_layanan']; ?>" class="btn-delete" onclick="return confirm('Hapus?')">Hapus</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>
<script>
    const inputHarga = document.getElementById('inputHarga');
    const hargaMurni = document.getElementById('hargaMurni');
    inputHarga.addEventListener('keyup', function(e) {
        let val = this.value.replace(/[^0-9]/g, '');
        this.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        hargaMurni.value = val;
    });
</script>
</body>
</html>