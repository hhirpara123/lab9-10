<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: loginform.php");
    exit();
}

$title = "Welcome";
include('includes/header.php');
?>

<div class="container mt-5">
    <h1>Welcome</h1>
    <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong>!</p>
    <p>Your username is <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>.</p>
</div>

<?php include('includes/footer.php'); ?>