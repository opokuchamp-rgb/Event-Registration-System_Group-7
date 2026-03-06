<?php
session_start();
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user'] = $user['fullname'];
            $_SESSION['image'] = $user['profile_image'];

            header("Location: dashboard.php");
            exit();

        } else {
            echo "Incorrect password!";
        }

    } else {
        echo "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
<h2>Login</h2>
</header>

<section>

<form method="POST">

Email:
<input type="email" name="email" required>

Password:
<input type="password" name="password" required>

<button type="submit">Login</button>

</form>

</section>

</body>
</html>