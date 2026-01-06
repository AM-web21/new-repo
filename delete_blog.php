<?php
session_start();
include 'db.php';
if(!$_SESSION['user_id']){  
    echo "<script>window.location='login_form.php';</script> "; 
 exit();
}
$blog_id = $_GET['id'];

$sql = "DELETE FROM blog WHERE id = $blog_id";

if ($conn->query($sql)) {
    echo "<script>alert('Blog deleted'); window.location='blog.php';</script>";
} else {
    echo "Error deleting blog";
}
?>