<?php
include 'navbar.php';
?>

<?php
$profile_id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;
$user_id = $_SESSION['user_id'];

if (isset($profile_id, $action)) {


    if ($action === 'unfollow') {
        $conn->query("
            DELETE FROM relation
            WHERE follower_id = $user_id
              AND following_id = $profile_id
        ");
    }

    if ($action === 'follow') {
        $check = $conn->query("
            SELECT id FROM relation
            WHERE follower_id = $user_id
              AND following_id = $profile_id
        ");

        if ($check->num_rows === 0) {
            $conn->query("
                INSERT INTO relation (follower_id, following_id)
                VALUES ($user_id, $profile_id)
            ");
        }
    }
}


// blog count

$blog_sql = "SELECT Count(*) AS total_blogs FROM blog where user_id = $user_id";
$blog_result = $conn->query($blog_sql);
$blog_row = $blog_result->fetch_assoc();

$total_blogs = $blog_row['total_blogs'];

// follower count

$follower_sql = "SELECT Count(*) AS total_followers FROM relation where following_id = $user_id";
$follower_result = $conn->query($follower_sql);
$follower_row = $follower_result->fetch_assoc();

$total_followers  = $follower_row['total_followers'];

// following count

$following_sql = "SELECT Count(*) AS total_following FROM relation where follower_id = $user_id";
$following_result = $conn->query($following_sql);
$following_row = $following_result->fetch_assoc();

$total_following  = $following_row['total_following'];

// for following list 

$followinglist_sql = "SELECT relation.follower_id, relation.following_id, user.id, user.name, user.email
FROM relation
JOIN user ON relation.following_id = user.id
WHERE relation.follower_id = $user_id
";

$following_result = $conn->query($followinglist_sql);

$following_ids = [];


// for follower list

$followerlist_sql = "SELECT user.id, user.name, user.email, relation.follower_id, relation.following_id
FROM relation
JOIN user ON relation.follower_id = user.id
WHERE relation.following_id = $user_id
";
$follower_result = $conn->query($followerlist_sql);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .page-header {
        text-align: center;
        padding: 20px;
        font-size: 28px;
        font-weight: bold;
        background: white;
        border-bottom: 2px solid #ddd;
    }

    .card-info {
        background: #ffffff;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.09);
    }
</style>

<body>

    <div class="page-header">User Profile</div>
    <div class="container mt-5">
        <div class="row justify-content-center">

            <div class="col-md-5">

                <!-- Profile Card -->
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <!-- Top Section -->
                        <div class="d-flex align-items-center gap-3">
                            <img src="<?= $profile_image ?>" class="rounded-circle me-4" width="100" height="100"
                                alt="Profile">

                            <div>

                                <h4 class="mb-1">User Name</h4>
                                <p class="text-muted mb-2"><?= "@" . $current_user ?></p>

                                <div class="d-flex gap-4">
                                    <div>
                                        <strong>Blogs</strong>
                                        <div class="text-muted small"><?= $total_blogs ?></div>

                                    </div>
                                    <div>
                                        <strong>Followers</strong>
                                        <!-- <div class="text-muted small"><?= $total_followers ?></div> -->
                                        <a href="" data-bs-toggle="modal" data-bs-target="#staticBackdropfollowers"
                                            class="text-decoration-none">
                                            <div class="text-muted small"><?= $total_followers ?></div>
                                        </a>
                                    </div>
                                    <div>
                                        <strong>Following</strong>
                                        <!-- <div class="text-muted small"><?= $total_following ?></div> -->
                                        <a href="" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                            class="text-decoration-none">
                                            <div class="text-muted small"><?= $total_following ?></div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-info mt-4 ">
                            <h4 class="mb-4 text-center ">Your Contact Info</h4>

                            <div class="row text-center mt-4">

                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Phone</p>
                                    <?php if (empty($current_number)) { ?> <h6>Number Not Available</h6>
                                    <?php } else { ?>
                                        <h6><?= $current_number ?></h6> <?php } ?>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Address</p>
                                    <?php if (empty($current_address)) { ?> <h6>Address Not Available</h6>
                                    <?php } else { ?>
                                        <h6><?= $current_address ?></h6> <?php } ?>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Email</p>
                                    <h6><?= $current_email ?></h6>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Joined</p>
                                    <h6><?= $join_time ?></h6>
                                </div>

                            </div>
                        </div>



                    </div>
                </div>

            </div>
        </div>
    </div>



    <!-- Modal // for following list  -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 text-center" id="staticBackdropLabel">Following List</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                     
                   <?php while ($following_row = $following_result->fetch_assoc()) {
                    $following_ids[] = $following_row['following_id'];
                    ?>
                        
                    <ul class="list-group">
                       
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= $following_row['name']?></strong><br>
                                    <small class="text-muted"><?= $following_row['email'] ?></small>
                                </div>

                                <a href="user_profile.php?id=<?= $following_row['following_id'] ?>&action=unfollow"
                                    class="btn btn-outline-danger btn-sm">
                                    Unfollow
                                </a>
                            </li>

                    </ul>

                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for follower list -->
    <div class="modal fade" id="staticBackdropfollowers" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 text-center" id="staticBackdropLabel">Follower List</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <ul class="list-group">
                        <?php while ($follower = $follower_result->fetch_assoc()) {
                            $Following = in_array($follower['id'], $following_ids);
                        ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= $follower['name'] ?></strong><br>
                                    <small class="text-muted"><?= $follower['email'] ?></small>
                                </div>

                                <?php if ($Following) { ?>
                                    <a href="user_profile.php?id=<?= $follower['id'] ?>&action=unfollow"
                                        class="btn btn-outline-danger btn-sm">
                                        Unfollow
                                    </a>
                                <?php } else { ?>
                                    <a href="user_profile.php?id=<?= $follower['id'] ?>&action=follow"
                                        class="btn btn-outline-primary btn-sm">
                                        Follow back
                                    </a>
                                <?php } ?>
                            </li>
                        <?php } ?>
                    </ul>


                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>