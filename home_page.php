  <?php
  include 'navbar.php';
?>
  <?php
// include 'db.php';
// session_start();

$user_id = $_SESSION['user_id']; 

if(isset($_POST['save'])){
  $number = $_POST['number'];
  $address = $_POST['address'];

  $sql = "UPDATE user SET number='$number', address='$address' WHERE id='$user_id'";

  if($conn->query($sql)){
    echo "<script>
      alert('Contact Info Saved');
      window.location.href = 'contact.php';
    </script>";
    exit;
  } else {
    echo "Error: " . $conn->error;
  }
}

?>

  <!doctype html>
  <html lang="en">

  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>MyWebsite - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
  </head>

  <body>

    <main class="container mt-5">
      <div class="p-5 bg-light rounded text-center">
        <h1>Welcome to MyWebsite</h1>

        <p class="lead">A simple homepage.</p>
        <p class="lead">Name: <?php echo $current_user; ?></p>
        <p class="lead">Email: <?php echo $current_email; ?></p>

      </div>
    </main>


    <!-- popup message  -->


    <!-- 
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal"
      data-bs-whatever="@mdo">Open modal for @mdo</button> -->

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="false">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <!-- <h1 class="modal-title fs-5" id="exampleModalLabel">Enter Your Contact Info</h1> -->
            <h1 class="modal-title fs-5" id="exampleModalLabel">
              <?php echo empty($current_number) && empty($current_address)  ? "Enter Your Contact Info" : "Update Your Contact Info"; ?>
            </h1>

            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form action="" method="Post">
              <div class="mb-3">
                <label for="recipient-name" class="col-form-label">Number:</label>
                <input value="<?php echo $current_number; ?>" type="number" class="form-control" id="recipient-name"
                  name="number">
              </div>
              <div class="mb-3">
                <label for="message-text" class="col-form-label">Address:</label>
                <textarea class="form-control" id="message-text"
                  name="address"> <?php echo $current_address; ?></textarea>
              </div>

              <div class="modal-footer">
                <button type="submit" class="btn btn-primary" name="save">Save</button>
              </div>
            </form>
          </div>


        </div>
      </div>
    </div>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"
      integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script>
     



<?php if(!isset($_SESSION['popup'])) { ?>
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(function () {
        var modalElement = document.getElementById('exampleModal');
        var modal = new bootstrap.Modal(modalElement);
        modal.show();
    }, 3000);
});
<?php
$_SESSION['popup'] = true;
} ?>
 
 
       

    </script>
  </body>

  </html>