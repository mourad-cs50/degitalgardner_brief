<?php
 
session_start();
include('config/database.php');


if (isset($_POST['submit'])) {
    userregister($conn);
} 

if (isset($_POST['login'])) {
    userlogin($conn);
} 

function userregister($conn) {
   
    $name = stripslashes(strtolower($_POST['username']));
    $email = stripslashes($_POST['useremail']);
    $password = stripslashes($_POST['userpassword']);
    $confirmPassword = stripslashes($_POST['confirmpassword']);

   
    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $_SESSION['register_error'] = "please fill the inputs";
        header('location:register.php');
        exit();
    }

   
    if ($password !== $confirmPassword) {
        $_SESSION['register_error'] = "unmatching password";
        header('location:register.php');
        exit();
    }

    $check = mysqli_query($conn, "SELECT * FROM register WHERE username='$name'");
     if(mysqli_num_rows($check) > 0){ $_SESSION['register_error'] = "username existe";
    header('location:register.php'); exit(); }
    
    $Password = password_hash($password, PASSWORD_DEFAULT);

   
    $sql = "INSERT INTO register (username, email, pasword, inscriptiondate)
            VALUES ('$name', '$email', '$Password', NOW())";

    mysqli_query($conn, $sql);


    header('location:login.php');
    exit;
}

function userlogin($conn) {
    $email = ($_POST['loginmail']);
    $password =($_POST['loginpassword']);

    if (!$email || !$password) {
        $_SESSION['login_error'] = "Please fill all inputs";
    } else {
        $result = mysqli_query($conn, "SELECT * FROM register WHERE email='$email'");
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['pasword'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('location:dashboard.php');
            exit;
            
        } else {
            $_SESSION['login_error'] = $user ? "Incorrect password" : "Email not found";
        }
    }

    header('location:login.php');
    exit;
}



?>
