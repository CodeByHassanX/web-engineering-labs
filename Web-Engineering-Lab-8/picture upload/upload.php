<!DOCTYPE html>
<html>
<head>
    <title>File Upload Form</title>
</head>
<body>

<h2>Upload Image</h2>

<form action="pic.php" method="post" enctype="multipart/form-data">
    
    Name: <input type="text" name="addcategory" required><br><br>
    
    Select Image: <input type="file" name="image" required><br><br>
    
    <input type="submit" name="submit" value="Upload File">

</form>

</body>
</html>
