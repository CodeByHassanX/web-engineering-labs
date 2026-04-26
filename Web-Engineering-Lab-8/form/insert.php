<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $login_id = $_POST['login_id'];
    $password = $_POST['password'];
    $agreed = isset($_POST['agreed']) ? 1 : 0;

    $query = "INSERT INTO form (name, gender, email, address, login_id, password, agreed)
     VALUES ('$name', '$gender', '$email', '$address', '$login_id', '$password', $agreed)";   
     mysqli_query($conn, $query);
     echo "User registered successfully!";
}
?>