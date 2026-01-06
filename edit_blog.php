<?php include 'navbar.php'; ?>

<?php

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$blog_id = $_GET['id'];
$sql = "SELECT * FROM blog WHERE id = $blog_id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    die("Blog not found");
}

$blog = $result->fetch_assoc();

$blog_image = $blog['image'];

if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $short_desc = trim($_POST['short_desc']);
    $description = trim($_POST['description']);
    $image = $_FILES['image']['name'];


    if (empty($name) || empty($short_desc) || empty($description)) {
        echo "<script>alert('Please fill in all fields.'); window.location='edit_blog.php';</script>";
        exit();
    }



    if (!empty($_FILES['image']['name'])) {

        $target_dir = "uploads/";
        $file_name = uniqid() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $blog_image = $file_name;
        }
    }


    $sql = "UPDATE blog SET name='$name', short_desc='$short_desc', description='$description', image='$blog_image' WHERE id='$blog_id'";

    if ($conn->query($sql)) {
        echo "<script>alert('Blog updated successfully'); window.location='blog.php';</script>";
    } else {
        echo "<script>alert('Failed to update blog: " . $conn->error . "'); window.location='edit_blog.php';</script>";
    }
}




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
            <div class="col-md-8">

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">

                        <h3 class="fw-bold mb-4">Update Blog</h3>

                        <form action="edit_blog.php?id=<?php echo $blog['id']; ?>" method="POST"
                            enctype="multipart/form-data">

                            <!-- Blog Title -->
                            <div class="mb-3">
                                <label class="form-label">Blog Title</label>
                                <input type="text" name="name" value="<?php echo $blog['name']; ?>" class="form-control"
                                    required>
                            </div>

                            <!-- Short Description -->
                            <div class="mb-3">
                                <label class="form-label">Short Description</label>
                                <textarea name="short_desc" class="form-control" rows="2"
                                    required><?php echo $blog['short_desc']; ?></textarea>
                                <small class="text-muted">
                                    Shown on blog listing (max 2–3 lines)
                                </small>
                            </div>

                            <!-- Full Description -->
                            <div class="mb-3">
                                <label class="form-label">Blog Content</label>
                                <textarea name="description" class="form-control" rows="6"
                                    required><?php echo $blog['description']; ?></textarea>
                            </div>

                            <!-- Blog Image -->
                            <div class="mb-3">
                                <label class="form-label">Blog Image</label>
                                <br><br>
                                <img src="uploads/<?= $blog_image ?>" width="80" height="80">

                                <br><br>
                                <input type="file" name="image" class="form-control">
                            </div>

                            <!-- Submit -->
                            <button type="submit" name="update" class="btn btn-primary">
                                Update Blog
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>