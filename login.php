<?php
session_start();
include('db/conn.php');

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);

    if (password_verify($password, $row['password'])) {

        $_SESSION['username'] = $row['username'];
        $_SESSION['fullname'] = $row['fullname'];

        header("Location: welcome.php");
        exit();

    } else {
        header("Location: loginform.php?error=Wrong password");
        exit();
    }

} else {
    header("Location: loginform.php?error=User not found");
    exit();
}
?>