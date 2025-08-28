<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_siswa";

$koneksi = new mysqli($host, $user, $pass, $db_name);

if ($koneksi->connect_error){
    die("koneksi gagal: ". $koneksi->connect_error);
}
?>