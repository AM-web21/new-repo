<?php
include 'navbar.php';
?>


<?php

$sql = "SELECT * FROM user WHERE status = 1";
$result = $conn->query($sql);


?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container my-5">

    <div class="text-center mb-4">
      <h2 class="fw-bold">Deactivated Users</h2>
      <p class="text-muted">Manage deactivated users</p>
    </div>

    <div class="d-flex justify-content-end mb-5">
      <a href="admin_dashboard.php" class="btn btn-primary">Back to admin dashboard</a>
    </div>

    <div class="card shadow-sm border-0">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0 text-center">Users List</h5>
      </div>

      <div class="card-body">

        <div class="table-responsive">
          <table class="table table-hover align-middle text-center">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Blogs</th>
                <th>Followers</th>
                <th>Following</th>
                <!-- <th>Status</th> -->
                <th>Actions</th>
              </tr>
            </thead>


            
            <?php while ($row = $result->fetch_assoc()) {
              $user_id = $row['id'];
              $user_name = $row['name'];
              $user_email = $row['email'];

              $blog_sql = "SELECT Count(*) as total_blog FROM blog WHERE user_id = $row[id]";
              $blog_result = $conn->query($blog_sql);

              $blog_row = $blog_result->fetch_assoc();
              $total_blogs = $blog_row['total_blog'];

              $follower_sql = "SELECT Count(*) as total_follower FROM relation WHERE following_id = $row[id]";
              $follower_result = $conn->query($follower_sql);

              $follower_row = $follower_result->fetch_assoc();
              $total_followers = $follower_row['total_follower'];

              $following_sql = "SELECT Count(*) as total_following FROM relation WHERE follower_id = $row[id]";
              $following_result = $conn->query($following_sql);

              $following_row = $following_result->fetch_assoc();
              $total_followings = $following_row['total_following'];
            ?>
              <tbody>

                <tr>
                  <td> <?= $user_id ?> </td>
                  <td><?= $user_name ?></td>
                  <td><?= $user_email ?></td>
                  <td><?= $total_blogs ?></td>
                  <td><?=  $total_followers ?></td>
                  <td><?= $total_followings ?></td>
                  <!-- <td>
                    <span class="badge bg-success">Active</span>
                  </td> -->
                  <td>
                    <!-- <button class="btn btn-sm btn-primary">View</button>
                    <button class="btn btn-sm btn-warning">Edit</button>
                    <button class="btn btn-sm btn-danger">Delete</button> -->
                    <a  href="active_user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success" onclick=" return confirm('Are you sure?')">Active</a>
                  </td>
                </tr>

              </tbody>
            <?php } ?>
          </table>
        </div>

      </div>
    </div>

  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>