<?php
include 'db.php';
include 'session.php';

if (!isset($_GET['id'], $_GET['action'])) {
    header("Location: home_page.php");
    exit;
}

$user_id    = $_SESSION['user_id'];
$profile_id = $_GET['id'];
$action     = $_GET['action'];

if ($action === 'follow') {

    $sql_check = "SELECT id FROM relation WHERE follower_id = $user_id AND following_id = $profile_id";
    $check = $conn->query($sql_check);

    if ($check->num_rows === 0) {
        $sql = "INSERT INTO relation (follower_id, following_id) VALUES ($user_id, $profile_id)";  
        $conn->query($sql);
    }

} elseif ($action === 'unfollow') {

    $sql_dlt = "DELETE FROM relation where follower_id = $user_id AND following_id = $profile_id";
    $conn->query($sql_dlt);
}

header("Location: search_profile.php?u_id=$profile_id");
exit;

?>


