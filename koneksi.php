<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kopi_senja";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

date_default_timezone_set('Asia/Jakarta');

function rupiah($angka) {
    return "Rp " . number_format((int) $angka, 0, ',', '.');
}
?>