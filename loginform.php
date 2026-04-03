<?php
$title = "Login";
include('includes/header.php');
?>

<div class="container">
    <h1 class="mb-4">Login</h1>

    <?php
    if (isset($_GET['error'])) {
        echo "<div class='alert alert-danger'>" . htmlspecialchars($_GET['error']) . "</div>";
    }
    ?>

    <form action="login.php" method="post" class="w-50">
        <div class="mb-3">
            <input type="email" class="form-control" name="email" placeholder="Enter Email" required>
        </div>

        <div class="mb-3">
            <input type="password" class="form-control" name="password" placeholder="Enter Password" required>
        </div>

        <button type="submit" class="btn btn-success">Login</button>
    </form>
</div>

<?php
include('includes/footer.php');
?>