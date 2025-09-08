<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != 0) {
    header("Location: admin.php");
    exit();
}

// Dummy user data for demonstration
$userId = 101;
$username = "testuser";
$name = "John Doe";
$email = "johndoe@example.com";
$dob = "2000-05-15";
$gender = "M";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Dashboard - WatchMart</title>
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/dashboard.css">
    <link rel="stylesheet" href="styles/modal.css">
    <link rel="stylesheet" href="styles/form.css">
    <link rel="stylesheet" href="styles/button.css">
</head>

<body>
    <?php include './components/navbar.php' ?>

    <main>
        <section class="user-grid">
            <!-- Left empty column -->
            <div></div>

            <!-- Main user container -->
            <section class="user-container">
                <div class="user-header">
                    <h1>My Dashboard</h1>
                    <p>Manage your profile from here</p>
                </div>

                <div class="user-content">
                    <h2>Profile Information</h2>
                    <div class="profile-info">
                        <div class="profile-info-content">
                            <div class="avatar-container">
                                <img src="./public/user-avatar.svg" alt="avatar" class="avatar">
                            </div>
                            <div class="details">
                                <p>#username</p>
                                <p>Name</p>
                                <p>Email</p>
                            </div>
                        </div>
                        <button class="btn btn-primary" onclick="openModal('editProfileModal')">
                            <img src="./public/edit.svg" alt="Edit" />
                            Edit Profile
                        </button>
                    </div>
                </div>

                <!-- session messages -->
                <?php if (isset($_SESSION['msg'])): ?>
                    <div id="sessionAlert" class="alert <?php echo $_SESSION['status'] === 'success' ? 'alert-success' : 'alert-error'; ?>">
                        <?php echo htmlspecialchars($_SESSION['msg']); ?>
                    </div>
                    <?php
                    unset($_SESSION['msg'], $_SESSION['status']);
                    ?>
                <?php endif; ?>
            </section>

            <!-- Right empty column -->
            <div></div>
        </section>
    </main>

    <?php include './components/footer.php' ?>

    <?php
    $modalId = "editProfileModal";
    $modalTitle = "Edit Profile";
    $modalContent = "
        <form method='POST' action='#' class='form-content'>
            <label>User ID</label>
            <input type='text' name='user_id' value='{$userId}' readonly>

            <label>Username</label>
            <input type='text' name='username' value='" . htmlspecialchars($username, ENT_QUOTES) . "' readonly>

            <label>Name</label>
            <input type='text' name='name' value='" . htmlspecialchars($name, ENT_QUOTES) . "' required>

            <label>Email</label>
            <input type='email' name='email' value='" . htmlspecialchars($email, ENT_QUOTES) . "' required>

            <label>Date of Birth</label>
            <input type='date' name='dob' value='{$dob}' required>

            <label>Gender</label>
            <select name='gender' required>
                <option value='M' " . ($gender === 'M' ? 'selected' : '') . ">Male</option>
                <option value='F' " . ($gender === 'F' ? 'selected' : '') . ">Female</option>
                <option value='O' " . ($gender === 'O' ? 'selected' : '') . ">Other</option>
            </select>

            <button type='submit' class='btn btn-primary'>Save Changes</button>
        </form>
    ";
    include 'components/modal.php';
    ?>

    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.style.display = "flex";
            setTimeout(() => modal.classList.add("show"), 10);
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove("show");
            setTimeout(() => modal.style.display = "none", 300);
        }
    </script>
</body>

</html>