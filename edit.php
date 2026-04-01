<?php
include 'function.php';

$id = $_GET['id'];

// ambil data dari database
$result = mysqli_query($conn, "SELECT * FROM posting WHERE id=$id");

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Posting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="max-width:500px;">
    <div class="card shadow">
        <div class="card-body">

            <h4>Edit Posting</h4>

            <form action="update.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control" value="<?php echo $data['judul']; ?>">
                </div>

                <div class="mb-3">
                    <label>Caption</label>
                    <textarea name="caption" class="form-control"><?php echo $data['caption']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?php echo $data['tanggal']; ?>">
                </div>

                <div class="mb-3">
                    <label>Ganti Gambar (opsional)</label>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <button class="btn btn-primary w-100">Update</button>

            </form>

        </div>
    </div>
</div>

</body>
</html>