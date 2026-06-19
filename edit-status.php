<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'auth.php';
include 'koneksi.php';

$id = $_GET['id'];
$get_data = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan = '$id'");
$data = mysqli_fetch_assoc($get_data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $berat = $_POST['berat'];
    $status = $_POST['status'];
    $tgl_keluar = $_POST['tanggal_keluar'];

    $update = mysqli_query($conn, "UPDATE pelanggan SET nama='$nama', berat='$berat', status='$status', tanggal_keluar='$tgl_keluar' WHERE id_pelanggan='$id'");
    
    if ($update) {
        echo "<script>alert('Status cucian berhasil diperbarui!'); window.location='status_cucian.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Status Cucian</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #0d0118; color: #f0eaf8; margin: 0; padding: 0; }
        .main { margin-left: 260px; padding: 40px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #00D9F5; }
        input, select { width: 100%; padding: 10px; background: rgba(255,255,255,0.05); border: 1px solid rgba(0,217,245,0.3); color: white; border-radius: 6px; }
        button { background: #00D9F5; color: #0d0118; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<main class="main">
    <h2>✏️ Edit Status Cucian</h2>
    <form action="" method="POST">
        <div class="form-group"><label>Nama Pelanggan</label><input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required></div>
        <div class="form-group"><label>Berat (Kg)</label><input type="number" name="berat" value="<?= htmlspecialchars($data['berat']) ?>" required></div>
        <div class="form-group">
            <label>Status Cucian</label>
            <select name="status">
                <option value="Baru" <?= $data['status'] == 'Baru' ? 'selected' : '' ?>>Baru</option>
                <option value="Proses" <?= $data['status'] == 'Proses' ? 'selected' : '' ?>>Proses</option>
                <option value="Selesai" <?= $data['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
        </div>
        <div class="form-group"><label>Estimasi Tanggal Keluar</label><input type="date" name="tanggal_keluar" value="<?= htmlspecialchars($data['tanggal_keluar']) ?>" required></div>
        <button type="submit" name="update">Perbarui Status</button>
    </form>
</main>
</body>
</html>