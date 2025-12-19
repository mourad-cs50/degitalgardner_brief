<?php
$servername = "localhost";
$username = "";
$password = "password";

$conn = mysqli_connect($servername, $username, $password);


if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully";

if (isset($_POST["register"])) {
    registerUser($conn);}

function registerUser($conn)
{
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];

    if (empty($username) || empty($password) || empty($confirmPassword) || empty($email)) {
        $_SESSION["register_error"] = "credentials must not be empty !";
        return;
    }

    if ($password !== $confirmPassword) {
        $_SESSION["register_error"] = "password mismatch with confirmpassword!";
        return;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);
    $query = "insert into users (name, email, motPasse, dateInscription) values (:username, :email, :password, now())";

    $stmt = $conn->prepare($query);


    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);

    $stmt->execute();


    unset($_SESSION["register_error"]);

}


   
?>
