<?php
session_start();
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

                <!-- session messages -->
                <?php if (isset($_SESSION['status']) && isset($_SESSION['msg'])): ?>
                    <p style="color: <?= $_SESSION['status'] === 'error' ? 'red' : 'green' ?>;">
                        <?= $_SESSION['msg']; ?>
                    </p>
                    <?php unset($_SESSION['status'], $_SESSION['msg']); ?>
                <?php endif; ?>

                <form method="POST" action="./actions/login-user.php" class="form-content">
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
