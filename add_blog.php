
<?php include 'navbar.php'; ?>  

<?php 
// $success = [];
// $error = [];

// if (isset($_GET['status']) && $_GET['status'] === 'success') {
//     $success = "Blog added successfully!";
// }
// if (isset($_POST['publish'])) {
    
//     $name = trim($_POST['name']);
//     $short_desc = trim($_POST['short_desc']);
//     $description = trim($_POST['description']);

//     if (empty($name) || empty($short_desc) || empty($description)) {
//         $error = "Please fill in all fields.";
//     } else {
        
//         $blog_image = 'blog1.jpg';
        
//         if (!empty($_FILES['image']['name'])) {
//             $target_dir = "uploads/";
//             $blog_image = uniqid() . "_" . basename($_FILES['image']['name']);
//             move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $blog_image);
//         }

//         $sql = "INSERT INTO blog (name, short_desc, description, image, user_id)
//                 VALUES ('$name', '$short_desc', '$description', '$blog_image', '$user_id')";

// if ($conn->query($sql)) {
//     header("Location: add_blog.php?status=success");
//     exit();
// } else {
//     $error = "Failed to add blog.";
// }
// }
// }

if (isset($_POST['publish'])) {
    $name = trim($_POST['name']);
    $short_desc = trim($_POST['short_desc']);
    $description = trim($_POST['description']);

    if (!empty($name) && !empty($short_desc) && !empty($description)) {
        $blog_image = 'blog1.jpg';
        if (!empty($_FILES['image']['name'])) {
            $target_dir = "uploads/";
            $blog_image = uniqid() . "_" . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $blog_image);
        }

        $sql = "INSERT INTO blog (name, short_desc, description, image, user_id)
                VALUES ('$name', '$short_desc', '$description', '$blog_image', '$user_id')";

        if ($conn->query($sql)) {
            $_SESSION['success'] = "Blog added successfully!";
            // header("Location: add_blog.php");
            exit();
        } else {
            $_SESSION['error'] = "Failed to add blog.";
            // header("Location: add_blog.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Please fill in all fields.";
        // header("Location: add_blog.php");
        exit();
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
   
<div class="container mt-3">

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="alert">
        <?= $_SESSION['success']; ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert" id="alert">
        <?= $_SESSION['error']; ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>


<!-- <?php if (!empty($success)) { ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="alert">
        <?= $success ?>
    </div>
<?php } ?>

<?php if (!empty($error)) { ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert" id="alert">
        <?= $error ?>
    </div>
<?php } ?> -->


</div>

<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">

                    <h3 class="fw-bold mb-4">Add New Blog</h3>

                    <form action="add_blog.php" method="POST" enctype="multipart/form-data">

                        <!-- Blog Title -->
                        <div class="mb-3">
                            <label class="form-label">Blog Title</label>
                            <input type="text" name="name" class="form-control" >
                        </div>

                        <!-- Short Description -->
                        <div class="mb-3">
                            <label class="form-label">Short Description</label>
                            <textarea name="short_desc" class="form-control" rows="2" required></textarea>
                            <small class="text-muted">
                                Shown on blog listing (max 2–3 lines)
                            </small>
                        </div>

                        <!-- Full Description -->
                        <div class="mb-3">
                            <label class="form-label">Blog Content</label>
                            <textarea name="description" class="form-control" rows="6" required></textarea>
                        </div>

                        <!-- Blog Image -->
                        <div class="mb-3">
                            <label class="form-label">Blog Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <!-- Submit -->
                        <button type="submit" name="publish" class="btn btn-primary">
                            Publish Blog
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>


<script>

    setTimeout(function() {
        var alert = document.getElementById('alert');
        if (alert) {
            alert.style.display = 'none';
        }
    }, 5000);
</script>
</body>
</html>
