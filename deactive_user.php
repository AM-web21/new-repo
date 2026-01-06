<?php
include 'db.php';
include 'session.php';

$id = $_GET['id'];
$inactive_sql = "UPDATE user SET status = 1 WHERE id = $id";
if ($conn->query($inactive_sql)){
    echo "<script>alert('User Deactivated'); window.location='deactivated_users.php';</script>";
} else {
    echo "Error: " . $conn->error;
}


?>