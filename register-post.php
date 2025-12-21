<?php
 
session_start();
include('config/database.php');


if (isset($_POST['submit'])) {
    userregister($conn);
    header('location:dashboard.php');
} 

function userregister($conn) {
   
    $name = stripslashes(strtolower($_POST['username']));
    $email = stripslashes($_POST['useremail']);
    $password = stripslashes($_POST['userpassword']);
    $confirmPassword = stripslashes($_POST['confirmpassword']);

   
    $Password = password_hash($password, PASSWORD_DEFAULT);

   
    $sql = "INSERT INTO register (username, email, pasword, inscriptiondate)
            VALUES ('$name', '$email', '$Password', NOW())";

    mysqli_query($conn, $sql);


    header('location:login.php');
    exit;
}

?>





