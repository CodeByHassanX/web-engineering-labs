<?php
$conn = mysqli_connect("localhost", "root", "", "form");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>