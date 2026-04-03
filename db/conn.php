<?php
$conn = mysqli_connect("localhost", "root", "", "lab9");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>