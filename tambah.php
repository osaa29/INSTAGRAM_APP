<!DOCTYPE html>
<html>
<head>
    <title>Tambah Posting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="max-width:500px;">
    <div class="card shadow">
        <div class="card-body">

            <h4>Tambah Posting</h4>

            <form action="proses.php" method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Caption</label>
                    <textarea name="caption" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Upload Gambar</label>
                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">Ukuran disarankan 1:1 (1080x1080)</small>
                </div>

                <button class="btn btn-primary w-100">Upload</button>

            </form>

        </div>
    </div>
</div>

</body>
</html>