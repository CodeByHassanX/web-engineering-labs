<?php
include 'db.php';
if (isset($_POST['submit'])) {
    $name = $_POST['addcategory'];
    $file = $_FILES['image'];
    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_size = $file['size'];
    $file_type = $file['type'];

    $allowed = ["image/jpeg", "image/png", "image/gif"];
    if (in_array($file_type, $allowed) && $file_size < 2000000) {
        if (!file_exists("uploads")) {
            mkdir("uploads", 0777, true);
        }
        $target = "uploads/" . basename($file_name);
        if (move_uploaded_file($file_tmp, $target)) {

            $query = "INSERT INTO files (name, image) VALUES ('$name', '$target')";
            mysqli_query($conn, $query);

            echo "File uploaded and data saved successfully.<br>";
            echo "<img src='$target' width='200'>";

        } else {
            echo "Upload failed.";
        }
    } else {
        echo "Invalid file. Only JPG, PNG, GIF under 2MB allowed.";
    }
}
?>
