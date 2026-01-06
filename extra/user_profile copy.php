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
        <div class="row justify-content-center">
            <div class="col-md-8">

                <!-- Profile Card -->
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <!-- Top Section -->
                        <div class="d-flex align-items-center">
                            <img src="default_avatar.jpg" class="rounded-circle me-4" width="100" height="100"
                                alt="Profile">

                            <div class="row">
                                <div class="col">

                                    <h4 class="mb-1">User Name</h4>
                                </div>
                                <div class="col">
                                    
                                    <button class="btn btn-primary btn-sm">
                                        Follow
                                    </button>
                                </div>
                                <!-- <p class="text-muted mb-2">@username</p> -->

                                <!-- Stats -->
                                <div class="d-flex gap-4">
                                    <div>
                                        <strong>Blogs</strong>
                                        <div class="text-muted small">90</div>
                                    </div>
                                    <div>
                                        <strong>Followers</strong>
                                        <div class="text-muted small">120</div>
                                    </div>
                                    <div>
                                        <strong>Following</strong>
                                        <div class="text-muted small">234</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Bio -->
                        <p class="mb-3 text-muted">
                            Short bio goes here. This section should stay small.
                        </p>

                        <!-- Action Button -->


                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>