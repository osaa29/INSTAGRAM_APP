<?php
$conn = mysqli_connect("localhost", "root", "", "db_instagram");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>