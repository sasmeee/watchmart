<?php
include '../utils/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $adminName = $_POST['admin_name'] ?? '';
    $adminUsername = $_POST['admin_username'] ?? '';
    $adminPassword = $_POST['admin_password'] ?? '';

    if (empty($adminName) || empty($adminUsername) || empty($adminPassword)) {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'All fields are required!';
    } else {
        $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);

        $sql = "INSERT INTO admins (name, username, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $adminName, $adminUsername, $hashedPassword);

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
