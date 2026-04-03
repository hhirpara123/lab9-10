<?php
include('db/conn.php');

$firstname = trim($_POST['firstname']);
$lastname = trim($_POST['lastname']);
$fullname = $firstname . " " . $lastname;

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password !== $confirm_password) {
    die("Passwords do not match.");
}

$checkEmail = "SELECT * FROM users WHERE email = '$email'";
$resultEmail = mysqli_query($conn, $checkEmail);

if (mysqli_num_rows($resultEmail) > 0) {
    die("Email already exists. <a href='signupform.php'>Go back</a>");
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (fullname, email, username, password)
        VALUES ('$fullname', '$email', '$username', '$hashed_password')";

if (mysqli_query($conn, $sql)) {
    echo "Signup successful! <a href='loginform.php'>Login here</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>