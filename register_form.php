<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">
    <div class="container">

        <div id="msg" class="mt-3"></div>
    </div>

        <div class="container py-5" style="max-width:420px;">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">

            <h3 class="text-center mb-4">Register</h3>

            <form id="registerForm">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Your name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Your email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Create password" required>
                </div>

                <button class="btn btn-dark w-100" type="submit" name="register">Create Account</button>
                <!-- <input type="btn" class="btn btn-dark w-100"> -->
            </form>

            <p class="text-center mt-3 mb-0">
                Already have an account?
                <a href="login_form.php">Login</a>
            </p>

            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <script>

        $('#registerForm').on('submit', function (e) {
            e.preventDefault();

            let formData = new FormData(this);
            formData.append('method', 'register');

            $.ajax({
                url:'backend.php',
                type:'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    response = response.trim();
                    if (response === "success") {
                        alert("Registration successful");
                        window.location.href = "login_form.php";
                    } else {
                        $('#msg').html('<div class="alert alert-danger">' + response +
                            '</div>');
                    }
                }
            });
        });

    </script>

    
</body>

</html>