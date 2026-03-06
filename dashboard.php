<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header><h2>Dashboard</h2></header>

<section>
    <h3>Welcome <?php echo $_SESSION['user']; ?></h3>
    <img src="uploads/<?php echo $_SESSION['image']; ?>" width="150">
    <br><br>
    <a href="logout.php">Logout</a>
</section>

</body>
</html>