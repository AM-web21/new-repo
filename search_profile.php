<?php
include 'navbar.php';
include 'db.php';

if (!isset($_GET['u_id'])) {
    include 'error_display.php';
    exit;
}

$id = $_GET['u_id'];

$user_sql = "SELECT * FROM user WHERE id = $id AND status = 0";
$user_result = $conn->query($user_sql);

if ($user_result->num_rows === 0) {
    include 'error_display.php';
    exit;
}

$row = $user_result->fetch_assoc();
$image = !empty($user['image']) ? $user['image'] : 'default_avatar.jpg';

$blog_sql = "SELECT * FROM blog WHERE user_id = $id";
$blogs = $conn->query($blog_sql);


$following = false;

if ($user_id != $id) {

    $check = $conn->query("
        SELECT id FROM relation
        WHERE follower_id = $user_id
        AND following_id = $id
    ");

    if ($check && $check->num_rows > 0) {
        $following = true;
    }
}


// <!-- for total numbers of blogs followes following  -->

$sql = "SELECT Count(*) AS count FROM blog where user_id = $id";
$result = $conn->query($sql);

$blogs_num = $result->fetch_assoc();

$total_blogs = $blogs_num['count'];

$sql = "SELECT Count(*) AS followers FROM relation where following_id = $id";
$result = $conn->query($sql);

$follower_num = $result->fetch_assoc();

$total_followers = $follower_num['followers'];

$sql = "SELECT Count(*) AS followings FROM relation where follower_id = $id";
$result = $conn->query($sql);

$following_num = $result->fetch_assoc();

$total_following = $following_num['followings'];


?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .blog-img {
        height: 220px;
        object-fit: cover;
        width: 100%;
    }

    .blog-card {
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .blog-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    }

    .blog-card-body {
        display: flex;
        flex-direction: column;
        padding: 20px;
    }

    .card-text {
        flex-grow: 1;
        color: #555;
        font-size: 15px;
    }

    .read-btn {
        align-self: flex-start;
        font-size: 12px;
        border-radius: 20px;
    }

    .blog-img-wrapper {
        position: relative;
        overflow: hidden;
    }

    .blog-actions {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        gap: 10px;
        opacity: 0;
        transition: opacity 0.25s ease;
    }

    .blog-img-wrapper:hover .blog-actions {
        opacity: 1;
    }

    .action-icon {
        background: rgba(255, 255, 255, 0.9);
        color: #333;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        text-decoration: none;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .action-icon:hover {
        transform: scale(1.1);
    }
</style>

<body>


    <div class="container mt-5">
        <div class="row justify-content-center">

            <div class="col-md-9">
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">


                    <div class="bg-dark" style="height:140px;"></div>

                    <div class="card-body text-center">


                        <img src="uploads/<?= $image ?>" class="rounded-circle border border-4 border-white shadow"
                            style="margin-top:-80px" width="160" height="160">

                        <h3 class="mt-3 fw-bold"><?= $row['name'] ?></h3>

                        <!-- <div class="d-flex gap-4">
                            <div>
                                <strong>Blogs</strong>
                                <div class="text-muted small"><?= $total_blogs ?></div>
                            </div>
                            <div>
                                <strong>Followers</strong>
                                <div class="text-muted small"><?= $total_followers ?></div>
                            </div>
                            <div>
                                <strong>Following</strong>
                                <div class="text-muted small"><?= $total_following ?></div>
                            </div>
                        </div> -->

                        
                          <div class="d-flex gap-4 justify-content-center mt-3 mb-3">
                            <div>
                                <strong>Blogs</strong>
                                <div class="text-muted small"><?= $total_blogs ?></div>
                            </div>
                            <div>
                                <strong>Followers</strong>
                                <div class="text-muted small"><?= $total_followers ?></div>
                            </div>
                            <div>
                                <strong>Following</strong>
                                <div class="text-muted small"><?= $total_following ?></div>
                            </div>
                        </div>

                        <!-- <p class="text-muted mb-1"><?= $row['email'] ?></p> -->


                        <?php if ($user_id != $id) { ?>

                        <?php if ($following) { ?>
                        <a href="follow.php?id=<?= $row['id'] ?>&action=unfollow"
                            class="btn btn-sm btn-outline-danger mt-2">
                            Unfollow
                        </a>
                        <?php } else { ?>
                        <a href="follow.php?id=<?= $row['id'] ?>&action=follow"
                            class="btn btn-sm btn-outline-primary mt-2">
                            Follow
                        </a>
                        <?php } ?>

                        <?php } ?>

                        <!-- <i class="bi bi-person-plus-fill"></i> -->
                        <hr>



                        <div class="row text-center mt-4">

                            <div class="col-md-6 mb-3">
                                <p class="mb-1 text-muted">Phone</p>
                                <?php if (empty($row['number'])) { ?> <h6>Number Not Available</h6> <?php } else { ?>
                                <h6><?= $row['number'] ?></h6> <?php } ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <p class="mb-1 text-muted">Address</p>
                                <?php if (empty($row['address'])) { ?> <h6>Address Not Available</h6> <?php } else { ?>
                                <h6><?= $row['address'] ?></h6> <?php } ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <p class="mb-1 text-muted">Email</p>
                                <h6><?= $row['email'] ?></h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <p class="mb-1 text-muted">Joined</p>
                                <h6><?= $row['created_at'] ?></h6>
                            </div>

                        </div>

                        <hr>
                    </div>
                </div>
            </div>


        </div>
    </div>


    <!-- post  -->

    <div class="container mt-5">

        <div class="text-center mb-4">
            <h2 class="fw-bold"> Blogs</h2>
        </div>

        <div class="row mt-5">

            <?php
            if ($blogs->num_rows > 0) {
                while ($row_blogs = $blogs->fetch_assoc()) {
            ?>
            <div class="col-md-4 mb-4">
                <div class="blog-card shadow-sm border-0 rounded-4 h-100">

                    <?php $blog_image = 'uploads/' . $row_blogs['image']; ?>
                    <div class="blog-img-wrapper">
                        <img src="<?= $blog_image ?>" class="card-img-top rounded-top-4 blog-img" alt="Blog">
                    </div>


                    <div class="blog-card-body">
                        <h5 class="fw-bold"><?= $row_blogs['name'] ?></h5>

                        <p class="text-muted small mb-2">
                            <?= $row_blogs['created_at'] ?>
                        </p>

                        <p class="card-text">
                            <?= $row_blogs['short_desc'] ?>
                        </p>

                        <a href="blog_details.php?id=<?= $row_blogs['id'] ?>" class="btn btn-outline-primary read-btn">
                            Read more →
                        </a>

                    </div>

                </div>
            </div>

            <?php
                }
            } else { ?>
            <div class="text-center mb-4">
                <h2 class="fw-bold"> No Blogs Uploaded!</h2>
            </div>
            <?php

            }
            ?>

        </div>
    </div>


 



</body>

</html>