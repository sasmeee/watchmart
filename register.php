<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Register - WatchMart</title>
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
                <h2>Sign Up</h2>

                <!-- session messages -->
                <?php if (isset($_SESSION['status']) && isset($_SESSION['msg'])): ?>
                    <p style="color: <?= $_SESSION['status'] === 'error' ? 'red' : 'green' ?>;">
                        <?= $_SESSION['msg']; ?>
                    </p>
                    <?php unset($_SESSION['status'], $_SESSION['msg']); ?>
                <?php endif; ?>

                <form method="POST" action="./actions/create-user.php" class="form-content">

                    <div class="name-row">
                        <div class="form-content">
                            <label for="first-name">First Name</label>
                            <input type="text" id="first-name" name="first-name" placeholder="Enter your first name" required>
                        </div>
                        <div class="form-content">
                            <label for="last-name">Last Name</label>
                            <input type="text" id="last-name" name="last-name" placeholder="Enter your last name" required>
                        </div>
                    </div>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>

                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" required>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>

                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" required>

                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select your gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>

                    <label for="location">Location</label>
                    <select id="location" name="location" required>
                        <option value="">Select your location</option>
                        <option value="Ampara">Ampara</option>
                        <option value="Anuradhapura">Anuradhapura</option>
                        <option value="Badulla">Badulla</option>
                        <option value="Batticaloa">Batticaloa</option>
                        <option value="Colombo">Colombo</option>
                        <option value="Galle">Galle</option>
                        <option value="Gampaha">Gampaha</option>
                        <option value="Hambantota">Hambantota</option>
                        <option value="Jaffna">Jaffna</option>
                        <option value="Kalutara">Kalutara</option>
                        <option value="Kandy">Kandy</option>
                        <option value="Kegalle">Kegalle</option>
                        <option value="Kilinochchi">Kilinochchi</option>
                        <option value="Kurunegala">Kurunegala</option>
                        <option value="Mannar">Mannar</option>
                        <option value="Matale">Matale</option>
                        <option value="Matara">Matara</option>
                        <option value="Monaragala">Monaragala</option>
                        <option value="Mullaitivu">Mullaitivu</option>
                        <option value="Nuwara Eliya">Nuwara Eliya</option>
                        <option value="Polonnaruwa">Polonnaruwa</option>
                        <option value="Puttalam">Puttalam</option>
                        <option value="Ratnapura">Ratnapura</option>
                        <option value="Trincomalee">Trincomalee</option>
                        <option value="Vavuniya">Vavuniya</option>
                    </select>

                    <button type="submit" class="btn btn-primary">Sign Up</button>

                    <p class="extra-links">
                        Already have an account? <a href="login.php">Login</a>
                    </p>
                </form>
            </div>
        </div>
    </main>

    <?php include './components/footer.php' ?>
</body>

</html>
