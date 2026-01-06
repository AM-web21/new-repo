<?php
session_start();
include 'db.php';
if(!$_SESSION['user_id']){  
    echo "<script>window.location='login_form.php';</script> "; 
 exit();
}
$id = $_GET['id'];

// $sql = "DELETE FROM about WHERE id = $id";
$sql = "UPDATE about SET is_deleted = 1 WHERE id = $id AND user_id = {$_SESSION['user_id']}";

if ($conn->query($sql)) {
    echo "<script>alert('Topic deleted'); window.location='about_me.php';</script>";
} else {
    echo "Error deleting topic";
}
?>   