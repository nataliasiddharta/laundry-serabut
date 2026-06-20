<?php 
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'"));
$query_paket = mysqli_query($conn, "SELECT * FROM paket ORDER BY nama_paket ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data | Laundry Serabut</title>
    <style>
        :root { 
            --bg: #0d0118; --cyan: #00D9F5; --magenta: #FF2D8F; --sidebar-w: 260px; 
            --card: rgba(255, 255, 255, 0.04); --border: rgba(255, 255, 255, 0.08);
            --text: #f0eaf8; --muted: rgba(240, 234, 248, 0.45);
        }
        [data-theme="light"] {
            --bg: #f5f6fa; --card: #ffffff; --border: rgba(12, 3, 34, 0.08); --text: #120322; --muted: rgba(18, 3, 34, 0.55);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        html, body { 
            min-height: 100%; 
            background-color: var(--bg); 
            color: var(--text); 
            font-family: 'Segoe UI', sans-serif; 
            transition: background-color 0.3s ease, color 0.3s ease; 
        }
        
        body::before { 
            content: ""; position: fixed; inset: 0; 
            background: radial-gradient(circle at 10% 20%, rgba(255,45,143,0.12) 0%, transparent 40%), 
                        radial-gradient(circle at 90% 80%, rgba(0,217,245,0.08) 0%, transparent 40%); 
            pointer-events: none; z-index: -1; 
        }

        .page { position: absolute; top: 0; left: var(--sidebar-w); right: 0; min-height: 100vh; padding: 36px 32px 60px; }
        @media (max-width: 880px) { .page { left: 0; padding: 24px 16px 48px; } }

        .container { max-width: 650px; margin: 0 auto; background: var(--card); border: 1px solid var(--border); border-radius: 24px; padding: 30px; backdrop-filter: blur(20px); }
        @media (max-width: 480px) { .container { padding: 20px; border-radius: 16px; } }

        h2 { font-size: 1.5rem; font-weight: 800; margin-bottom: 6px; color: var(--text); }
        .subtitle { color: var(--muted); font-size: 0.85rem; margin-bottom: 25px; }

        .section-label { font-size: 0.75rem; font-weight: 700; color: var(--cyan); letter-spacing: 1.2px; text-transform: uppercase; margin: 20px 0 10px; display: block; border-bottom: 1px solid rgba(0, 217, 245, 0.15); padding-bottom: 5px; }
        [data-theme="light"] .section-label { color: #007fa1; }
        
        .form-group { margin-bottom: 16px; display: flex; flex-direction: column; gap: 6px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 480px) { .form-row { grid-template-columns: 1fr; gap: 0; } }

        label { font-size: 0.78rem; font-weight: 600; color: var(--text); }
        
        input[type="text"], input[type="number"], input[type="date"], select, textarea {
            width: 100%; padding: 12px 16px; background: rgba(255, 255, 255, 0.03); 
            border: 1px solid var(--border); border-radius: 12px; color: var(--text); 
            font-family: inherit; font-size: 0.88rem; outline: none; transition: 0.2s;
        }
        [data-theme="light"] input, [data-theme="light"] select, [data-theme="light"] textarea { background: #f0f0f0; }
        
        input:focus, select:focus, textarea:focus { border-color: var(--cyan); background: rgba(0, 217, 245, 0.02); box-shadow: 0 0 10px rgba(0, 217, 245, 0.15); }

        .btn-group { display: flex; gap: 14px; margin-top: 24px; }
        @media (max-width: 480px) { .btn-group { flex-direction: column-reverse; } }

        .btn-simpan { flex: 2; padding: 12px; border-radius: 12px; background: linear-gradient(135deg, var(--cyan), #009cb0); color: #0d0118; font-size: 0.88rem; font-weight: 700; border: none; cursor: pointer; text-align: center; box-shadow: 0 0 14px rgba(0,217,245,0.3); transition: 0.2s; }
        .btn-simpan:hover { box-shadow: 0 0 24px rgba(0,217,245,0.5); }
        
        .btn-batal { flex: 1; padding: 12px; border-radius: 12px; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border); color: var(--muted); font-size: 0.88rem; font-weight: 600; text-decoration: none; text-align: center; transition: 0.2s; }
        .btn-batal:hover { background: rgba(255, 255, 255, 0.1); color: var(--text); }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="page">
    <div class="container">
        <h2>Ubah Data</h2>
        <div class="subtitle">Perbarui informasi data transaksi pelanggan di bawah ini</div>
        
        <form action="proses-ubah.php" method="POST">
            <input type="hidden" name="id" value="<?= $data['id_pelanggan']; ?>">
            
            <div class="section-label">Informasi Pelanggan</div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="telepon" value="<?= htmlspecialchars($data['telepon']); ?>" required>
            </div>
            
            <div class="section-label">Detail Cucian & Pembayaran</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Paket Layanan</label>
                    <select name="id_layanan" required>
                        <option value="" >- Pilih Paket -</option>
                        <?php while($p = mysqli_fetch_array($query_paket)) { ?>
                            <option value="<?= $p['id_layanan']; ?>" <?= ($data['id_layanan'] == $p['id_layanan']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($p['nama_paket']); ?> (Rp <?= number_format($p['harga']); ?>/kg)
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Berat (Kg)</label>
                    <input type="number" step="0.1" name="berat" value="<?= htmlspecialchars($data['berat']); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="metode_bayar" required>
                    <option value="Tunai" <?= ($data['metode_bayar'] == 'Tunai') ? 'selected' : ''; ?>>Tunai</option>
                    <option value="QRIS" <?= ($data['metode_bayar'] == 'QRIS') ? 'selected' : ''; ?>>QRIS</option>
                    <option value="Transfer" <?= ($data['metode_bayar'] == 'Transfer') ? 'selected' : ''; ?>>Transfer</option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan Tambahan</label>
                <textarea name="keterangan" placeholder="Catatan pakaian robek, luntur, jenis pakaian, dll (opsional)"><?= htmlspecialchars($data['keterangan']); ?></textarea>
            </div>
            
            <div class="section-label">Tanggal</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" value="<?= htmlspecialchars($data['tanggal_masuk']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" value="<?= htmlspecialchars($data['tanggal_keluar']); ?>" required>
                </div>
            </div>
            
            <div class="btn-group">
                <a href="index.php" class="btn-batal">Batal</a>
                <button type="submit" class="btn-simpan">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>