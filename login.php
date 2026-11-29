<?php
session_start();

if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="frontend/css/style.css">
</head>

<body class="login-body">

<div class="login-box">

    <h1>Hospital Management</h1>
    <h3>Admin Login</h3>

    <?php if (isset($_GET['error'])) { ?>
        <p class="error">Invalid username or password!</p>
    <?php } ?>

    <form action="backend/login.php" method="POST">

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit">Login</button>

    </form>

</div>

</body>
</html>