<?php
$koneksi = mysqli_connect("localhost", "root", "", "dbsekolah");
if (!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
