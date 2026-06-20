<?php 
include 'auth.php'; 
include 'koneksi.php';
$query_paket = mysqli_query($conn, "SELECT * FROM paket ORDER BY nama_paket ASC");

// Function untuk menentukan satuan yang tepat
function getSatuan($nama_paket) {
    $nama_lower = strtolower($nama_paket);
    
    // Paket yang per satuan (bukan per kg)
    $satuan_items = ['sepatu', 'tas', 'otak', 'helm', 'jaket kulit', 'jaket bulu', 'jas'];
    
    foreach ($satuan_items as $item) {
        if (strpos($nama_lower, $item) !== false) {
            return '/satuan';
        }
    }
    
    return '/kg';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Baru | Laundry Serabut</title>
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
        
        html, body { min-height: 100%; background-color: var(--bg); color: var(--text); font-family: 'Segoe UI', sans-serif; transition: background-color 0.3s ease, color 0.3s ease; }
        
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
        .section-label:first-of-type { margin-top: 0; }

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
        textarea { resize: vertical; min-height: 80px; }
        input:focus, select:focus, textarea:focus { border-color: var(--cyan); background: rgba(0, 217, 245, 0.02); box-shadow: 0 0 10px rgba(0, 217, 245, 0.15); }

        select option { background-color: #120322; color: #fff; }
        [data-theme="light"] select option { background-color: #ffffff; color: #120322; }

        .preview-box { background: rgba(0, 217, 245, 0.04); border: 1px dashed rgba(0, 217, 245, 0.3); border-radius: 14px; padding: 16px; display: flex; justify-content: space-between; align-items: center; margin: 20px 0; }
        .preview-box .label { font-size: 0.8rem; color: var(--muted); font-weight: 600; }
        .preview-box .value { font-size: 1.25rem; font-weight: 800; color: var(--cyan); text-shadow: 0 0 10px rgba(0, 217, 245, 0.4); }
        [data-theme="light"] .preview-box .value { color: #007fa1; text-shadow: none; }

        .btn-group { display: flex; gap: 14px; margin-top: 24px; }
        @media (max-width: 480px) { .btn-group { flex-direction: column-reverse; } }

        .btn-submit { flex: 2; padding: 12px; border-radius: 12px; background: linear-gradient(135deg, var(--magenta), #b5005e); color: #fff; font-size: 0.88rem; font-weight: 700; border: none; cursor: pointer; text-align: center; box-shadow: 0 0 14px rgba(255,45,143,0.3); transition: 0.2s; }
        .btn-submit:hover { box-shadow: 0 0 24px rgba(255,45,143,0.5); }
        
        .btn-batal { flex: 1; padding: 12px; border-radius: 12px; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border); color: var(--muted); font-size: 0.88rem; font-weight: 600; text-decoration: none; text-align: center; transition: 0.2s; }
        .btn-batal:hover { background: rgba(255, 255, 255, 0.1); color: var(--text); }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="page">
    <div class="container">
        <h2>Transaksi Baru</h2>
        <div class="subtitle">Silakan isi formulir di bawah ini untuk menambahkan data pelanggan baru</div>

        <form action="proses-tambah.php" method="POST">
            <div class="section-label">Informasi Pelanggan</div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama pelanggan" required>
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="telepon" placeholder="Contoh: 08123456xxx" required>
            </div>

            <div class="section-label">Detail Cucian & Pembayaran</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Paket Layanan</label>
                    <select name="id_layanan" id="paketSelect" onchange="hitungHarga()" required>
                        <option value="" data-harga="0">- Pilih Paket -</option>
                        <?php while($p = mysqli_fetch_array($query_paket)) { 
                            $satuan = getSatuan($p['nama_paket']);
                        ?>
                            <option value="<?= $p['id_layanan']; ?>" data-harga="<?= $p['harga']; ?>">
                                <?= htmlspecialchars($p['nama_paket']); ?> (Rp <?= number_format($p['harga']); ?><?= $satuan; ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Berat (Kg)</label>
                    <input type="number" step="0.1" name="berat" id="beratInput" placeholder="0.0" oninput="hitungHarga()" required>
                </div>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="metode_bayar" required>
                    <option value="Tunai">Tunai</option>
                    <option value="QRIS">QRIS</option>
                    <option value="Transfer">Transfer</option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan Tambahan</label>
                <textarea name="keterangan" placeholder="Catatan pakaian robek, luntur, jenis pakaian, dll (opsional)"></textarea>
            </div>

            <div class="preview-box">
                <div class="label">Estimasi Total Harga</div>
                <div class="value" id="hargaPreview">Rp 0</div>
            </div>

            <div class="section-label">Tanggal</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" required>
                </div>
                <div class="form-group">
                    <label>Estimasi Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" required>
                </div>
            </div>

            <div class="btn-group">
                <a href="index.php" class="btn-batal">Batal</a>
                <button type="submit" class="btn-submit">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelector('[name="tanggal_masuk"]').value = new Date().toISOString().split('T')[0];

    function hitungHarga() {
        const paketSelect = document.getElementById('paketSelect');
        const beratInput = document.getElementById('beratInput');
        const hargaPerKg = parseFloat(paketSelect.options[paketSelect.selectedIndex].getAttribute('data-harga')) || 0;
        const berat = parseFloat(beratInput.value) || 0;
        document.getElementById('hargaPreview').textContent = 'Rp ' + (berat * hargaPerKg).toLocaleString('id-ID');
    }
</script>
</body>
</html>