<?php
include 'select_user.php';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>MyWebsite - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>

<body>

    <!-- navbar  -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="home_page.php">MyWebsite</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText"
                aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="home_page.php">Home</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="about_me.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>

                    <form class="d-flex" role="search" method="get" action="search.php">

                        <div class="position-relative">
                            <input class="form-control" id="searchInput" type="search" name="search"
                                placeholder="Search Users... " aria-label="Search" />

                            <div id="suggestions" class="list-group position-absolute w-100" style="z-index:1000;">
                            </div>
                        </div>
                    </form>

                </ul>

                <div class="d-flex align-items-center">

                    <h5 class="me-4"> Welcome: <?php echo $current_user; ?> </h5>

                    <button class="btn btn-outline-primary me-2 p-0" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#loginPanel" aria-controls="loginPanel">
                        <?php $profile_image = !empty($current_image) ? 'uploads/' . $current_image : 'default_avatar.jpg';?>
                        <img src="<?= $profile_image ?>" alt="Profile" class="rounded-circle" width="35" height="35">
                    </button>


                </div>
            </div>
        </div>
    </nav>

    <!-- User Profile Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="loginPanel" aria-labelledby="loginPanelLabel"
        data-bs-backdrop="false">
        <div class="offcanvas-header">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="d-flex justify-content-center">
            <img src="<?= $profile_image ?>" alt="Profile" class="rounded-circle" width="100" height="100">
        </div>
        <div class="d-flex justify-content-center">
            <h5 class="me-4"> Welcome: <?php echo $current_user; ?> </h5>
        </div>


        <div class="offcanvas-body">

            <hr>


            <div class="list-group">
                <a href="user_profile.php" class="list-group-item list-group-item-action"><i
                        class="bi bi-person me-2"></i> User Profile</a>
                <a href="profile_page.php" class="list-group-item list-group-item-action"><i
                        class="bi bi-person me-2"></i> Edit Profile</a>


                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { ?>
                <a href="admin_dashboard.php" class="list-group-item list-group-item-action"><i
                        class="bi bi-person me-2"></i> Admin Dashboard</a>
                <?php }; ?>

                <!-- <a href="settings.php" class="list-group-item list-group-item-action"><i class="bi bi-gear me-2"></i>Settings</a> -->
                <a href="logout.php" class="list-group-item list-group-item-action text-danger"><i
                        class="bi bi-box-arrow-right me-2"></i>Logout</a>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>

$(document).ready(function () {
    
});

        var sinput = document.getElementById("searchInput");
        var sugbox = document.getElementById("suggestions");

        sinput.addEventListener("keyup", function () {
            var value = sinput.value.trim();

            if (value.length < 2) {
                sugbox.innerHTML = "";
                return;
            }
            fetch("search_suggest.php?search=" + value)
                .then(function (response) {
                    return response.text();

                })
                .then(function (data) {
                    sugbox.innerHTML = data;
                });
        });

        searchInput.addEventListener("keydown", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
            }
        });
    </script>

</body>

</html>