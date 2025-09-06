<!DOCTYPE html>
<html lang="en">

<head>
    <title>Dashboard - WatchMart</title>
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/dashboard.css">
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
                        <button>Edit Profile</button>
                    </div>
                </div>
            </section>

            <!-- Right empty column -->
            <div></div>
        </section>
    </main>

    <?php include './components/footer.php' ?>
</body>

</html>