<?php 
include 'db.php';

echo "<h2>Registered Users</h2>";
$query = "SELECT * FROM form";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {

 while ($row = mysqli_fetch_assoc($result)) {
    echo "Name: " . $row['name'] . "<br>";
    echo"gender: " . $row['gender'] . "<br>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Address: " . $row['address'] . "<br>";
    echo "Login ID: " . $row['login_id'] . "<br>";
    echo "Agreed: " . ($row['agreed'] ? "Yes" :
     "No") . "<br>";
    echo "<a href='update.php?id={$row['id']}'>Edit</a> | ";
    echo "<a href='delete.php?id={$row['id']}'>Delete</a>";
    echo "<hr>";
    }
    
} else {
    echo "No users found.";
}



?>