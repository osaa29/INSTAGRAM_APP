<?php
include 'function.php';

if (tambahPosting($_POST)) {
    header("Location: index.php");
} else {
    echo "Gagal!";
}
?>