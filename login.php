<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - WatchMart</title>
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/login.css">
</head>
<body>
    <?php include './components/navbar.php' ?>

    <main>
        <div class="login-box">
    <h2>Login</h2>
    <form>
      <div class="input-box">
        <label for="username">Username</label>
        <input type="text" id="username" placeholder="Enter your username" required>
      </div>
      <div class="input-box">
        <label for="password">Password</label>
        <input type="password" id="password" placeholder="Enter your password" required>
      </div>
      <button type="submit" class="btn">Login</button>
      <div class="extra-links">
        <a href="#">Forgot Password?</a> | 
        <a href="#">Sign Up</a>
      </div>
    </form>
  </div>

    </main>

    <?php include './components/footer.php' ?>
</body>
</html>