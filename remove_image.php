<?php 
include 'db.php'; 

if(!$_SESSION['user_id']){  
    echo "<script>window.location='login_form.php';</script> "; 
 exit();
}

$id = $_GET['id'];


$sql = "SELECT * FROM user WHERE id = $id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$current_image = $user['image'];


$update = "UPDATE user SET image = '' WHERE id = $id";

unlink("uploads/". $current_image);


if ($conn->query($update)) {
    echo "<script>alert('Image removed'); window.location='profile_page.php';</script>";
} else {
    echo "Error removing image";
}
?>
