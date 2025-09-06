<?php
include '../utils/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $adminId = $_POST['admin_id'] ?? '';

    if (empty($adminId)) {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'Admin ID is required!';
    } else {
        $stmt = $conn->prepare("DELETE FROM admins WHERE aid = ?");
        $stmt->bind_param("i", $adminId);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $_SESSION['status'] = 'success';
                $_SESSION['msg'] = 'Admin deleted successfully!';
            } else {
                $_SESSION['status'] = 'error';
                $_SESSION['msg'] = 'No admin found with the given ID.';
            }
        } else {
            $_SESSION['status'] = 'error';
            $_SESSION['msg'] = 'Failed to delete admin. Please try again.';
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
