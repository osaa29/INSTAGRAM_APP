<?php
include 'function.php';

$id = $_GET['id'];
hapusPosting($id);

header("Location: index.php");
?>