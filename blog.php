    <?php
    include 'navbar.php';
    ?>
    <?php

    $user_id = $_SESSION['user_id'];

    $sql = "SELECT * FROM blog WHERE user_id = $user_id";
    $result = $conn->query($sql);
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

        .card {
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        .card-body {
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

            <!-- Page Title -->
            <div class="text-center mb-4">
                <h2 class="fw-bold"> Blogs</h2>
                <!-- <p class="text-muted">Latest posts</p> -->

                <div class="d-flex justify-content-end mt-5">
                    <a href="add_blog.php" class="btn btn-primary" id="addBlogBtn">+ Add New Blog</a>
                </div>
            </div>

            <div class="row mt-5">

                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                ?>
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm border-0 rounded-4 h-100">

                                <?php $blog_image = 'uploads/' . $row['image']; ?>
                                <div class="blog-img-wrapper">
                                    <img src="<?= $blog_image ?>" class="card-img-top rounded-top-4 blog-img" alt="Blog">

                                    <div class="blog-actions">
                                        <a href="edit_blog.php?id=<?= $row['id'] ?>" class="action-icon edit-icon" title="Edit">
                                            ✏
                                        </a>
                                        <!-- <a href="delete_blog.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure?')">
                                    🗑 Delete
                                </a> -->
                                        <a href="delete_blog.php?id=<?= $row['id'] ?>" class="action-icon delete-icon"
                                            title="Delete" onclick="return confirm('Are you sure?')">
                                            🗑
                                        </a>
                                    </div>
                                </div>


                                <div class="card-body">
                                    <h5 class="fw-bold"><?= $row['name'] ?></h5>

                                    <p class="text-muted small mb-2">
                                        <?= $row['created_at'] ?>
                                    </p>

                                    <p class="card-text">
                                        <?= $row['short_desc'] ?>
                                    </p>

                                    <a href="blog_details.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary read-btn">
                                        Read more →
                                    </a>

                                </div>

                            </div>
                        </div>

                <?php
                    }
                }
                ?>

            </div>
        </div>


    </body>

    </html>