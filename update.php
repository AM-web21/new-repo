<?php

include("db.php");
session_start();
if(!$_SESSION['user_id']){  
    echo "<script>window.location='login_form.php';</script> "; 
 exit();
}

if (isset($_POST['update'])) {
    $id       = $_POST['id'];
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $number   = $_POST['number'];
    $address  = $_POST['address'];


    if (!preg_match("/^[A-Za-z ]+$/", $name)) {
        echo "<script>alert('Invalid name format.'); window.location='profile_page.php';</script>";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.'); window.location='profile_page.php';</script>";
        exit();
    }


    $check_email = "SELECT * FROM user WHERE email='$email' AND id != '$id'";
    $result = $conn->query($check_email);

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists.');
          window.location='profile_page.php';</script>";
        exit();
    }


    if (strlen($password) < 8) {
        echo "<script>alert('Password must be at least 8 characters long.'); window.location='profile_page.php';</script>";
        exit();
    }



    $sql = "SELECT * FROM user WHERE id='$id'";
    $result = $conn->query($sql);
    $userdata = $result->fetch_assoc();

    $user_image = $userdata['image'];


    if (!empty($_FILES['image']['name'])) {

        $target_dir  = "uploads/";
        $file_name   = uniqid() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $user_image = $file_name;
        }
    }

       // if (!empty($_FILES['image']['name'])) {

    //     $target_dir  = "uploads/";
    //     $file_name   =basename($_FILES["image"]["name"]);
    //     $target_file = $target_dir . $file_name;

    //     if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
    //         $user_image = $file_name;
    //     }
    // }

    $sql = "UPDATE user SET name='$name', email='$email', password='$password', number='$number', address='$address' , image='$user_image' WHERE id='$id'";

    if ($conn->query($sql)) {
        echo "<script>alert('Update Successful'); window.location='profile_page.php';</script>";
    } else {
        echo "<script>alert('Update Failed: " . $conn->error . "'); window.location='profile_page.php';</script>";
    }


}
