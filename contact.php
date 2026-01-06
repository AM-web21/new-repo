<?php 
include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f8fa;
        }
        .card-info {
            background: #ffffff;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        .card-form {
            background: #ffffff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        .card-form h3 {
            color: #0d6efd;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center g-4">

        <!-- Left side: Contact Info -->
        <div class="col-md-4">
            <div class="card-info">
                <h4 class="mb-4">Your Contact Info</h4>
                <p><strong>Name:</strong> <?= $user['name'] ?></p>
                <p><strong>Email:</strong> <?= $user['email'] ?></p>
                <p><strong>Phone:</strong> <?= $user['number'] ?></p>
                <p><strong>Address:</strong> <?= $user['address'] ?></p>
            </div>
        </div>

        <!-- Right side: Contact Form -->
        <div class="col-md-6">
            <div class="card-form">
                <h3 class="text-center mb-4">Send a Message</h3>

                <form action="contact.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" value="<?= $user['name'] ?>" name="name" class="form-control" placeholder="Enter your name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Your Email</label>
                        <input type="email" value="<?= $user['email'] ?>" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Your Phone Number</label>
                        <input type="number" value="<?= $user['number'] ?>" name="number" class="form-control" placeholder="Enter your phone e.g +92000-0000000" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" rows="5" class="form-control" placeholder="Write your message" required><?= $user['message'] ?? '' ?></textarea>
                    </div>

                    <button class="btn btn-primary w-100 py-2" type="submit" name="save">
                       Send Message
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
