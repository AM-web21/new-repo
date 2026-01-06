<?php
// include 'select_user.php';
// include 'db.php';
?>
<?php

if (!isset($_GET['u_id'])) {
    include 'error_display.php';
    exit;
}

$id = $_GET['u_id'];

$sql = "SELECT * FROM user WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    include 'error_display.php';
    exit;
}

$row = $result->fetch_assoc();
$image = !empty($row['image']) ? $row['image'] : 'default_avatar.jpg';

$sql = "SELECT * FROM blog WHERE user_id = $id";
$blogs = $conn->query($sql);

$following = false;

$check = $conn->query("
    SELECT id 
    FROM relation 
    WHERE follower_id = $user_id 
    AND following_id = $id
");

if ($check && $check->num_rows > 0) {
    $following = true;
    // echo "<script>alert('You are following this user')</script>";
}


// include 'search.php';

// header(Location: "search_profile.php?u_id=$id");
header("Location: search_profile.php?u_id=$id");
// exit;

?>

