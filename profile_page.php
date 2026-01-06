

<?php
include 'navbar.php';
?>



<!DOCTYPE html>
<html>

<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5" style="max-width:600px;">

            <div class="d-flex justify-content-center">
            <!-- <img src="default_avatar.jpg" alt="Profile" class="rounded-circle" width="100" height="100"> -->

            <img src="<?= $profile_image ?>" alt="Profile" class="rounded-circle" width="120" height="120">

        </div> 

        <h3>Edit User</h3>

        <form action="update.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $user['id'] ?>">

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" value="<?= $user['name'] ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" value="<?= $user['email'] ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="text" name="password" value="<?= $user['password'] ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label for="recipient-name" class="col-form-label">Number:</label>
                <input value="<?php echo $current_number; ?>" type="number" class="form-control" id="recipient-name"
                  name="number">
              </div>
              <div class="mb-3">
                <label for="message-text" class="col-form-label">Address:</label>
                <textarea class="form-control" id="message-text"
                  name="address"> <?php echo $current_address; ?></textarea>
              </div>

            <div class="mb-3">
                <label>Change Profile Image</label>
                <br><br>
                <img src="<?= $profile_image ?>" alt="" width="80" height="80">
                <br><br>
                <input type="file" name="image" class="form-control" >
            </div>

            <div class="mb-3">
                 <a href="remove_image.php?id=<?= $user['id'] ?>" class="btn btn-danger btn-sm">Remove Image</a>
            </div>

            <button class="btn btn-primary" name="update">Update</button>
        </form>

    </div>

</body>

</html>