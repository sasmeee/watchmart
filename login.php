<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === "user" && $password === "user") {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else if ($username === "admin" && $password === "admin") {
        $_SESSION['username'] = $username;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Login - WatchMart</title>
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/form.css">
    <link rel="stylesheet" href="styles/button.css">
    <link rel="stylesheet" href="styles/login.css">
</head>

<body>
    <?php include './components/navbar.php' ?>

    <main>
        <div class="login-container">
            <div class="login-content">
                <h2>Login</h2>

                <?php if ($error): ?>
                    <p style="color:red;"><?php echo $error; ?></p>
                <?php endif; ?>

                <form method="POST" action="" class="form-content">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>

                    <button type="submit" class="btn btn-primary">Login</button>

                    <p class="extra-links">
                        Haven't an account? <a href="register.php">Sign Up</a>
                    </p>
                </form>
            </div>
        </div>
    </main>

    <?php include './components/footer.php' ?>
</body>

</html>