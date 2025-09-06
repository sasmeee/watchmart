<?php
include '../utils/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = $_POST['user_id'] ?? '';

    if (empty($userId)) {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'User ID is required!';
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE uid = ?");
        $stmt->bind_param("i", $userId);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $_SESSION['status'] = 'success';
                $_SESSION['msg'] = 'User deleted successfully!';
            } else {
                $_SESSION['status'] = 'error';
                $_SESSION['msg'] = 'No user found with the given ID.';
            }
        } else {
            $_SESSION['status'] = 'error';
            $_SESSION['msg'] = 'Failed to delete user. Please try again.';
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
