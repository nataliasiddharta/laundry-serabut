<?php
include 'auth.php';
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Gunakan prepared statement untuk keamanan
    $stmt = mysqli_prepare($conn, "DELETE FROM pelanggan WHERE id_pelanggan = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: index.php?success=deleted");
        exit;
    } else {
        mysqli_stmt_close($stmt);
        header("Location: index.php?error=delete_failed");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>