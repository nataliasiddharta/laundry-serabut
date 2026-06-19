<?php
include("koneksi.php");

$nama        = mysqli_real_escape_string($conn, $_POST["nama"]);
$telepon     = mysqli_real_escape_string($conn, $_POST["telepon"]);
$tm          = mysqli_real_escape_string($conn, $_POST["tanggal_masuk"]);
$tk          = mysqli_real_escape_string($conn, $_POST["tanggal_keluar"]);
$berat       = (float)$_POST["berat"];
$id_layanan  = (int)$_POST["id_layanan"];
$jenis_kain  = mysqli_real_escape_string($conn, $_POST["jenis_kain"] ?? '');
$keterangan  = mysqli_real_escape_string($conn, $_POST["keterangan"] ?? '');
$metode_bayar = mysqli_real_escape_string($conn, $_POST["metode_bayar"] ?? 'Tunai');

// Ambil harga per kg dari tabel paket
$paket = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_paket, harga FROM paket WHERE id_layanan = '$id_layanan'"));
$harga_per_kg = $paket ? (float)$paket['harga'] : 0;
$harga = $berat * $harga_per_kg;

mysqli_query($conn, "INSERT INTO pelanggan (nama, telepon, tanggal_masuk, tanggal_keluar, berat, harga, status, id_layanan, jenis_kain, keterangan, metode_bayar) 
                     VALUES ('$nama', '$telepon', '$tm', '$tk', '$berat', '$harga', 'Baru', '$id_layanan', '$jenis_kain', '$keterangan', '$metode_bayar')");

echo "<script>alert('Transaksi berhasil disimpan! Total: Rp " . number_format($harga, 0, ',', '.') . "'); window.location='index.php';</script>";
?>