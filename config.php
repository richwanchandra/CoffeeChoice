<?php
$host = "localhost";
$user = "root";   // default XAMPP biasanya root
$pass = "";       // default password kosong
$db   = "decision";  // ini nama database
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
