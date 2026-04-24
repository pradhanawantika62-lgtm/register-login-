<?php
$conn = mysqli_connect("localhost", "root", "", "register-login");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>