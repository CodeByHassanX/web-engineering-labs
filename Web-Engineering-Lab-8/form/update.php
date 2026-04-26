<?php
include "db.php";

$id = $_GET['id'];

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    mysqli_query($conn, "UPDATE form SET name='$name', email='$email' WHERE id=$id");

    echo "Data Updated Successfully";
}

$result = mysqli_query($conn, "SELECT * FROM form WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<form method="POST" action="update.php">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

<input type="submit" value="Update">
</form>