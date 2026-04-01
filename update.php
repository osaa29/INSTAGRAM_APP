<?php
include 'function.php';

$id = $_POST['id'];
$judul = $_POST['judul'];
$caption = $_POST['caption'];
$tanggal = $_POST['tanggal'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

if ($gambar != "") {
    move_uploaded_file($tmp, "uploads/" . $gambar);

    mysqli_query($conn, "UPDATE posting SET 
        judul='$judul',
        caption='$caption',
        tanggal='$tanggal',
        gambar='$gambar'
        WHERE id=$id");
} else {
    mysqli_query($conn, "UPDATE posting SET 
        judul='$judul',
        caption='$caption',
        tanggal='$tanggal'
        WHERE id=$id");
}

header("Location: index.php");
?>