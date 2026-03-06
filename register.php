<?php
session_start();
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $image = $_FILES['profile_image']['name'];
    $target = "uploads/" . basename($image);

    if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {

        $sql = "INSERT INTO users (fullname, email, password, profile_image)
                VALUES ('$fullname', '$email', '$password', '$image')";

        if ($conn->query($sql) === TRUE) {
            echo "Registration successful!";
        } else {
            echo "Error: " . $conn->error;
        }

    } else {
        echo "File upload failed.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header><h2>Register</h2></header>

<section>
<form method="POST" enctype="multipart/form-data">

    Full Name:
    <input type="text" name="fullname" required>

    Email:
    <input type="email" name="email" required>

    Password:
    <input type="password" name="password" required>

    Profile Image:
    <input type="file" name="profile_image" required>

    <button type="submit">Register</button>

</form>
</section>

</body>
</html>