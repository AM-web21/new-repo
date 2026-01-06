<?php
// session_start();
include 'session.php';
include 'db.php';

// register backend 
if (isset($_POST['method']) && $_POST['method'] === 'register') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);


    if (!preg_match("/^[A-Za-z ]+$/", $name)) {
        echo "Invalid name format";
        exit;
    }


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        exit;
    }

    if (strlen($password) < 8) {
        echo "Password must be at least 8 characters";
        exit;
    }


    $check = $conn->query("SELECT id FROM user WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo "Email already exists";
        exit;
    }

    $sql = "INSERT INTO user (name, email, password)
            VALUES ('$name', '$email', '$password')";

    if ($conn->query($sql)) {
        echo "success";
    } else {
        echo "Something went wrong";
    }
}

// login backend 

if (isset($_POST['method']) && $_POST['method'] === 'login') {
    $res = 0;
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $sql = "SELECT * FROM user WHERE email = '$email' AND status = 0";
    $result = $conn->query($sql);


    if ($result->num_rows == 0) {
        $res = 'Email not found';
        echo $res;
        exit;
    }

    $row = $result->fetch_assoc();


    if ($password === $row['password']) {

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];

        // include 'session.php';
        $res = 'success';
        echo $res;
    } else {
        $res = 'Incorrect password';
        echo $res;
    }
}