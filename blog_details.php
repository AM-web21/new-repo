
<?php
include 'navbar.php';

if (!isset($_GET['id'])) {
echo "<script> alert('Blog not found'); window.location.href = 'blog.php';</script>";
} 
$id = $_GET['id'];

$sql = "SELECT * FROM blog WHERE id = $id";
$result = $conn->query($sql);
           
if ($result->num_rows === 0) {
    die("Blog not found");
}

$blog = $result->fetch_assoc();
$image = !empty($blog['image']) ? $blog['image'] : 'blog1.jpg';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-md-9">

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                <!-- Blog Image -->
                <img src="uploads/<?= $image ?>" class="img-fluid">

                <div class="card-body p-4">

                    <!-- Title -->
                    <h1 class="fw-bold mb-3">
                        <?= $blog['name'] ?>
                    </h1>

                    <!-- Meta -->
                    <p class="text-muted mb-4">
                        Published on <?= date('F d, Y', strtotime($blog['created_at'])) ?>
                    </p>

                    <!-- Content -->
                    <div class="fs-6 lh-lg">
                        <?= nl2br($blog['description']) ?>
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>