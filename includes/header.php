<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : "LoginLab"; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-secondary mb-4">
    <div class="container-fluid">

        <a class="navbar-brand" href="algoma.php">Algoma University</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="loginform.php">Lab Solutions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="welcome.php">Welcome</a>
                </li>
            </ul>

            <div class="d-flex">
                <a href="signupform.php" class="btn btn-info btn-sm me-2">Sign Up</a>
                <a href="loginform.php" class="btn btn-info btn-sm me-2">Login</a>
                <a href="logout.php" class="btn btn-info btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>