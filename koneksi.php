<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "";
$conn = mysqli_connect($host, $username, $password, $database) 
or die("Koneksi gagal: " . mysqli_connect_error());
