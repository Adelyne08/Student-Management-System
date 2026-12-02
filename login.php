<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Demo login credentials
    if ($username === "admin" && $password === "admin123") {

        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit;

    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container login-container">

    <h1>Student Management System</h1>
    <h2>Admin Login</h2>

    <?php if ($error != "") { ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST" action="login.php">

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