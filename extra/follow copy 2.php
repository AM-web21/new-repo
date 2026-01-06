<?php
include 'navbar.php';
// include 'db.php';
// session_start();
// if (!isset($_GET['id'], $_GET['action'])) {
//     header("Location: search.php");
//     exit;
// }

$profile_id = $_GET['id'];
$action = $_GET['action'];
if (isset($_GET['id'], $_GET['action'])) {
 if ($action === 'follow') {

    $check = $conn->query("
        SELECT id FROM relation 
        WHERE follower_id = $user_id 
        AND following_id = $profile_id
    ");

    if ($check->num_rows == 0) {
        $conn->query("
            INSERT INTO relation (follower_id, following_id)
            VALUES ($user_id, $profile_id)
        ");
    }
} elseif ($action === 'unfollow') {

    $conn->query("
        DELETE FROM relation
        WHERE follower_id = $user_id
        AND following_id = $profile_id 
    ");
}
header("Location: search.php");
exit;
}



// if ($profile_id == $user_id) {
//     header("Location: search.php");
//     exit;
// }

// if ($action === 'follow') {

//     $check = $conn->query("
//         SELECT id FROM relation 
//         WHERE follower_id = $user_id 
//         AND following_id = $profile_id
//     ");

//     if ($check->num_rows == 0) {
//         $conn->query("
//             INSERT INTO relation (follower_id, following_id)
//             VALUES ($user_id, $profile_id)
//         ");
//     }
// } elseif ($action === 'unfollow') {

//     $conn->query("
//         DELETE FROM relation
//         WHERE follower_id = $user_id
//         AND following_id = $profile_id 
//     ");
// }



// header("Location: search.php");
// exit;

?>

<?php
// include 'db.php';
// session_start();

// if (!isset($_GET['id'], $_GET['action'])) {
//     header("Location: search.php");
//     exit;
// }

// $profile_id = (int) $_GET['id'];
// $action = $_GET['action'];
// $user_id = $_SESSION['user_id'];

// // Prevent self-follow
// if ($profile_id === $user_id) {
//     header("Location: search.php");
//     exit;
// }

// if ($action === 'follow') {

//     $check = $conn->query("
//         SELECT id FROM relation 
//         WHERE follower_id = $user_id 
//         AND following_id = $profile_id
//     ");

//     if ($check->num_rows === 0) {
//         $conn->query("
//             INSERT INTO relation (follower_id, following_id)
//             VALUES ($user_id, $profile_id)
//         ");
//     }

// } elseif ($action === 'unfollow') {

//     $conn->query("
//         DELETE FROM relation
//         WHERE follower_id = $user_id
//         AND following_id = $profile_id
//     ");
// }

// header("Location: profile.php?id=$profile_id");
// exit;
