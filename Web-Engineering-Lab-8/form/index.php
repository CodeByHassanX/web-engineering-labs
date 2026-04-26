<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <h2>user form</h2>
<form method="POST" action="insert.php">
      Name: <input type="text" name="name"><br><br>

    Gender:
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <br><br>

    Email: <input type="email" name="email"><br><br>

    Address: <textarea name="address"></textarea><br><br>

    Login ID: <input type="text" name="login_id"><br><br>

    Password: <input type="password" name="password"><br><br>

    <input type="checkbox" name="agreed" value="1"> I agree with policy<br><br>

    <input type="submit" name="submit" value="Register">
</body>
</html>