<?php
include '../utils/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $prodId = $_POST['product_id'] ?? '';

    if (empty($prodId)) {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'Product ID is required!';
    } else {
        $stmt = $conn->prepare("DELETE FROM products WHERE prodId = ?");
        $stmt->bind_param("s", $prodId);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $_SESSION['status'] = 'success';
                $_SESSION['msg'] = 'Product deleted successfully!';
            } else {
                $_SESSION['status'] = 'error';
                $_SESSION['msg'] = 'No product found with the given ID.';
            }
        } else {
            $_SESSION['status'] = 'error';
            $_SESSION['msg'] = 'Failed to delete product. Please try again.';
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
