<?php
$title = "Sign Up";
include('includes/header.php');
?>

<div class="container">
    <h1 class="mb-4">Sign Up</h1>

    <form action="signup.php" method="post" id="signupForm">
        <div class="row mb-3">
            <div class="col">
                <input type="text" class="form-control" name="firstname" placeholder="First Name" required>
            </div>
            <div class="col">
                <input type="text" class="form-control" name="lastname" placeholder="Last Name" required>
            </div>
        </div>

        <div class="mb-3">
            <input type="text" class="form-control" name="username" placeholder="Username" required>
        </div>

        <div class="mb-3">
            <input type="email" class="form-control" name="email" placeholder="Email" required>
        </div>

        <div class="row mb-3">
            <div class="col">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
            </div>
            <div class="col">
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
            </div>
        </div>

        <div class="mb-3">
            <input type="text" class="form-control" name="address" placeholder="Address">
        </div>

        <div class="row mb-3">
            <div class="col">
                <input type="text" class="form-control" name="city" placeholder="City">
            </div>
            <div class="col">
                <input type="text" class="form-control" name="province" placeholder="Province">
            </div>
            <div class="col">
                <input type="text" class="form-control" name="postalcode" placeholder="Postal Code">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>

<?php
include('includes/footer.php');
?>