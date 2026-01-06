
<?php 
include 'navbar.php';

// if (!isset($_GET['id'])) {
//     include 'error_display.php';
//     exit;
// }

$id = $_GET['id'];
if(empty($id) && empty($user_id)){
    $sql = "INSERT INTO relation (follower_id, following_id) VALUES ($user_id, $id)";
    $conn->query($sql);
}
else {
    echo "<script>alert('You are already following this user');</script>";
};



// header("Location: search.php");
// echo "<script>window.location='search.php';</script>";
?>