<?php
include '../utils/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $adminName = $_POST['name'] ?? '';
    $adminEmail = $_POST['email'] ?? '';
    $adminUsername = $_POST['username'] ?? '';
    $adminPassword = $_POST['password'] ?? '';
    $adminRole = 1;

    if (empty($adminName) || empty($adminEmail) || empty($adminUsername) || empty($adminPassword)) {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'All fields are required!';
    } else {
        $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, username, password, role) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $adminName, $adminEmail, $adminUsername, $hashedPassword, $adminRole);

        if ($stmt->execute()) {
            $_SESSION['status'] = 'success';
            $_SESSION['msg'] = 'Admin added successfully!';
        } else {
            $_SESSION['status'] = 'error';
            $_SESSION['msg'] = 'Failed to add admin. Please try again.';
        }
        $stmt->close();
    }

    $conn->close();

    header("Location: ../admin.php");
    exit();
} else {
    header("Location: ../admin.php");
    exit();
}
