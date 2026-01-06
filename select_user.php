<?php
include 'db.php';
include 'session.php';
// if(!$_SESSION['user_id']){  
// if(!isset($_SESSION['user_id'])){
//     echo "<script>window.location='login_form.php';</script> "; 
//  exit();
// }

?>

<?php
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM user WHERE id='$user_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$current_user = $user['name'];
$current_email = $user['email'];
$current_image = $user['image']; 
$current_number = $user['number'];
$current_address = $user['address']; 
$join_time = $user['created_at']

?>
