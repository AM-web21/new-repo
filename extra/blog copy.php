<?php
include 'navbar.php';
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

    <!-- Page Heading -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">Our Blog</h1>
        <p class="text-muted">Insights, tutorials, and updates</p>
    </div>

    <div class="row">

        <!-- Blog Posts -->
        <div class="col-lg-8">

            <!-- Blog Card -->
            <div class="card mb-4 shadow-sm border-0 rounded-4 overflow-hidden">
                <img src="uploads/blog1.jpg" class="img-fluid" alt="Blog Image">

                <div class="card-body">
                    <span class="badge bg-primary mb-2">Technology</span>

                    <h3 class="card-title fw-bold">
                        How Web Development Is Changing Businesses
                    </h3>

                    <p class="text-muted small">
                        By Admin • March 2025
                    </p>

                    <p class="card-text">
                        Web development is no longer just about websites. It’s about
                        performance, scalability, and user experience…
                    </p>

                    <a href="blog-detail.php" class="btn btn-outline-primary">
                        Read More →
                    </a>
                </div>
            </div>

            <!-- Repeat Card -->
            <div class="card mb-4 shadow-sm border-0 rounded-4 overflow-hidden">
                <img src="uploads/blog2.jpg" class="img-fluid" alt="Blog Image">

                <div class="card-body">
                    <span class="badge bg-success mb-2">Business</span>

                    <h3 class="card-title fw-bold">
                        Why Small Businesses Need a Website
                    </h3>

                    <p class="text-muted small">
                        By Admin • February 2025
                    </p>

                    <p class="card-text">
                        In today’s digital world, a business without an online
                        presence is invisible…
                    </p>

                    <a href="blog-detail.php" class="btn btn-outline-primary">
                        Read More →
                    </a>
                </div>
            </div>

        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">

            <!-- Search -->
            <div class="card mb-4 shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <h5 class="fw-bold">Search</h5>
                    <input type="text" class="form-control" placeholder="Search blog...">
                </div>
            </div>

            <!-- Categories -->
            <div class="card mb-4 shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <h5 class="fw-bold">Categories</h5>
                    <ul class="list-unstyled mb-0">
                        <li><a href="#" class="text-decoration-none">Technology</a></li>
                        <li><a href="#" class="text-decoration-none">Business</a></li>
                        <li><a href="#" class="text-decoration-none">Education</a></li>
                        <li><a href="#" class="text-decoration-none">Marketing</a></li>
                    </ul>
                </div>
            </div>

            <!-- Recent Posts -->
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <h5 class="fw-bold">Recent Posts</h5>

                    <p class="mb-1">
                        <a href="#" class="text-decoration-none">
                            Web Trends in 2025
                        </a>
                    </p>
                    <p class="mb-1">
                        <a href="#" class="text-decoration-none">
                            PHP vs JavaScript
                        </a>
                    </p>
                    <p class="mb-0">
                        <a href="#" class="text-decoration-none">
                            Why UX Matters
                        </a>
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>