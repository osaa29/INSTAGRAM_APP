<?php
include 'config/koneksi.php';

/* =========================
   TAMBAH DATA (CREATE)
========================= */
function tambahPosting($data) {
    global $conn;

    $judul   = htmlspecialchars($data['judul']);
    $caption = htmlspecialchars($data['caption']);
    $tanggal = $data['tanggal'];

    // upload gambar
    $gambar = uploadGambar();
    if (!$gambar) {
        return false;
    }

    $query = "INSERT INTO posting (judul, caption, gambar, tanggal)
              VALUES ('$judul', '$caption', '$gambar', '$tanggal')";

    return mysqli_query($conn, $query);
}

/* =========================
   AMBIL DATA (READ)
========================= */
function getPosting() {
    global $conn;
    return mysqli_query($conn, "SELECT * FROM posting ORDER BY tanggal DESC");
}

/* =========================
   HAPUS DATA (DELETE)
========================= */
function hapusPosting($id) {
    global $conn;

    $id = (int)$id; // keamanan
    return mysqli_query($conn, "DELETE FROM posting WHERE id=$id");
}

/* =========================
   UPDATE DATA
========================= */
function updatePosting($data) {
    global $conn;

    $id      = (int)$data['id'];
    $judul   = htmlspecialchars($data['judul']);
    $caption = htmlspecialchars($data['caption']);
    $tanggal = $data['tanggal'];

    // cek apakah user upload gambar baru
    if ($_FILES['gambar']['name'] != "") {

        $gambar = uploadGambar();
        if (!$gambar) {
            return false;
        }

        $query = "UPDATE posting SET
                    judul   = '$judul',
                    caption = '$caption',
                    tanggal = '$tanggal',
                    gambar  = '$gambar'
                  WHERE id = $id";
    } else {

        $query = "UPDATE posting SET
                    judul   = '$judul',
                    caption = '$caption',
                    tanggal = '$tanggal'
                  WHERE id = $id";
    }

    return mysqli_query($conn, $query);
}

/* =========================
   FUNCTION UPLOAD GAMBAR
========================= */
function uploadGambar() {

    $namaFile = $_FILES['gambar']['name'];
    $tmp      = $_FILES['gambar']['tmp_name'];
    $error    = $_FILES['gambar']['error'];

    // cek apakah tidak ada file
    if ($error === 4) {
        echo "Pilih gambar terlebih dahulu!";
        return false;
    }

    // ambil ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensi, $ekstensiValid)) {
        echo "Format gambar harus JPG/JPEG/PNG!";
        return false;
    }

    // buat nama file baru biar tidak bentrok
    $namaBaru = uniqid() . '.' . $ekstensi;

    // pindahkan file
    move_uploaded_file($tmp, 'uploads/' . $namaBaru);

    return $namaBaru;
}
?>