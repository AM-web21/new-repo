<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">


    <div class="container">
        <div id="msg" class="mt-3"></div>
    </div>

    <div class="container py-5" style="max-width:420px;">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Login</h3>

                <form id="loginForm">

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Your email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Create password"
                            required>
                    </div>

                    <button class="btn btn-dark w-100" type="submit" name="login">Login</button>
                </form>


                <p class="text-center mt-3 mb-0">
                    Don't have an account?
                    <a href="register_form.php">Sign in</a>
                </p>

            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <script>
            
     
        $('#loginForm').on('submit', function (e) {
            e.preventDefault();
            var formData = new FormData(this);
            formData.append('method', 'login');
            $.ajax({
                url: 'backend.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    // console.log(response);
                    response = response.trim();
                    if (response === "success") {
                        // console.log(response);
                        window.location.href = "home_page.php";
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