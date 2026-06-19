<?php
include("koneksi.php");

// Membersihkan input dengan mysqli_real_escape_string
$id = mysqli_real_escape_string($conn, $_POST["id"]);
$nama = mysqli_real_escape_string($conn, $_POST["nama"]);
$telepon = mysqli_real_escape_string($conn, $_POST["telepon"]);
$tm = mysqli_real_escape_string($conn, $_POST["tanggal_masuk"]);
$tk = mysqli_real_escape_string($conn, $_POST["tanggal_keluar"]);
$berat = (int)$_POST["berat"]; // Mengubah ke integer untuk keamanan
$harga = $berat * 5000;

$query = "UPDATE pelanggan SET 
          nama = '$nama', 
          telepon = '$telepon', 
          tanggal_masuk = '$tm', 
          tanggal_keluar = '$tk', 
          berat = '$berat', 
          harga = '$harga' 
          WHERE id_pelanggan = '$id'";

$eksekusi = mysqli_query($conn, $query);

if ($eksekusi) {
    echo "<script>alert('Data berhasil diubah!'); window.location='index.php';</script>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>