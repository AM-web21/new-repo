<?php
include 'db.php';
include 'session.php';

$id = $_GET['id'];
$inactive_sql = "UPDATE user SET status = 0 WHERE id = $id";
if ($conn->query($inactive_sql)){
    echo "<script>alert('User Activated'); window.location='admin_dashboard.php';</script>";
} else {
    echo "Error: " . $conn->error;
}


?>