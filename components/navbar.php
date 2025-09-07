<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar">
    <a href="/" class="navbar-brand">
        <img src="../public/logo.png" alt="logo">
    </a>
    <ul class="navbar-links">
        <li><a href="/">Home</a></li>
        <li><a href="/shop.php">Watches</a></li>
        <li><a href="/about.php">About Us</a></li>
        <li><a href="/contact.php">Contact Us</a></li>

        <?php if (isset($_SESSION['username'])): ?>
            <!-- User is logged in -->
            <li><a href="/dashboard.php">Dashboard</a></li>
            <li><a href="/logout.php">Logout</a></li>
        <?php else: ?>
            <!-- User not logged in -->
            <li><a href="/login.php">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>