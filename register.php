<!DOCTYPE html>
<html lang="en">

<head>
    <title>Register - WatchMart</title>
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/register.css">
</head>

<body>
    <?php include './components/navbar.php' ?>

    <main>
        <div class="login-box">
            <h2>Sign Up</h2>
            <form action="#" method="post">
                <!-- First Name -->
                <div class="input-box">
                    <label for="first-name">First Name</label>
                    <input type="text" id="first-name" name="first-name" placeholder="Enter your first name" required>
                </div>
                <!-- Last Name -->
                <div class="input-box">
                    <label for="last-name">Last Name</label>
                    <input type="text" id="last-name" name="last-name" placeholder="Enter your last name" required>
                </div>
                <!-- Email -->
                <div class="input-box">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <!-- Username -->
                <div class="input-box">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" required>
                </div>
                <!-- Password -->
                <div class="input-box">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                </div>
                <!-- Date of Birth -->
                <div class="input-box">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" required>
                </div>
                <!-- Gender -->
                <div class="input-box">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select your gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                        <option value="prefer-not-say">Prefer not to say</option>
                    </select>
                </div>
                <button type="submit" class="btn">Sign Up</button>
                <div class="extra-links">
                    Already have an account? <a href="#">Login</a>
                </div>
            </form>
    </main>

    <?php include './components/footer.php' ?>
</body>

</html>