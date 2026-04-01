<?php include 'function.php'; $data = getPosting(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>IG Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #fafafa;
            font-family: 'Segoe UI', sans-serif;
        }

        /* NAVBAR */
        .navbar-custom {
            background: white;
            border-bottom: 1px solid #eee;
            padding: 12px 20px;
        }

        .navbar-title {
            font-weight: 600;
            font-size: 20px;
        }

        .btn-post {
            border-radius: 20px;
            padding: 5px 15px;
        }

        /* GRID */
        .ig-wrapper {
            position: relative;
            cursor: pointer;
        }

        .ig-card {
            aspect-ratio: 1013 / 1350;
            overflow: hidden;
            border-radius: 12px;
            background: #ddd;
        }

        .ig-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s;
        }

        .ig-wrapper:hover img {
            transform: scale(1.07);
        }

        /* OVERLAY */
        .overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.4);
            opacity: 0;
            transition: 0.3s;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 10px;
        }

        .ig-wrapper:hover .overlay {
            opacity: 1;
        }

        /* CAPTION */
        .caption {
            color: white;
            font-size: 13px;
        }

        .caption strong {
            font-size: 14px;
        }

        .caption small {
            color: #ddd;
        }

        /* ACTION BUTTON */
        .action-btn {
            margin-top: 5px;
        }

        .action-btn a {
            font-size: 11px;
            padding: 3px 8px;
            margin-right: 5px;
            border-radius: 5px;
        }

        /* CARD SHADOW */
        .ig-wrapper {
            transition: 0.2s;
        }

        .ig-wrapper:hover {
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar-custom d-flex justify-content-between align-items-center">
    <div class="navbar-title">📸 IG Manager</div>
    <a href="tambah.php" class="btn btn-dark btn-sm btn-post">+ Posting</a>
</div>

<!-- CONTENT -->
<div class="container-fluid px-3 mt-3">

    <div class="row g-3">
        <?php 
        $count = 0;
        while($row = mysqli_fetch_assoc($data)) {
            if ($count == 9) break;
        ?>
        <div class="col-12 col-sm-6 col-md-4">
            <div class="ig-wrapper">

                <div class="ig-card">
                    <img src="uploads/<?php echo $row['gambar']; ?>">
                </div>

                <!-- OVERLAY -->
                <div class="overlay">
                    <div class="caption">
                        <strong><?php echo $row['judul']; ?></strong><br>
                        <?php echo substr($row['caption'], 0, 50); ?>...<br>
                        <small><?php echo $row['tanggal']; ?></small>
                    </div>

                    <div class="action-btn">
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
                    </div>
                </div>

            </div>
        </div>
        <?php $count++; } ?>
    </div>

</div>

</body>
</html>