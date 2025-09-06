<?php
include '../utils/db.php';
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prodId = $_POST['product_id'] ?? '';
    $prodName = $_POST['product_name'] ?? '';
    $prodImage = $_POST['product_image'] ?? '';
    $prodPrice = $_POST['product_price'] ?? '';

    if (empty($prodId) || empty($prodName) || empty($prodImage) || empty($prodPrice)) {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'All fields are required!';
        header("Location: admin.php");
        exit;
    }

    $stmt = $conn->prepare("UPDATE products SET prodName = ?, prodImage = ?, prodPrice = ? WHERE prodId = ?");
    $stmt->bind_param("ssds", $prodName, $prodImage, $prodPrice, $prodId);

    if ($stmt->execute()) {
        $_SESSION['status'] = 'success';
        $_SESSION['msg'] = 'Product updated successfully!';
    } else {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'Failed to update product. Please try again.';
    }

    $stmt->close();
    $conn->close();

    header("Location: ../admin.php");
    exit();
} else {
    header("Location: ../admin.php");
    exit();
}
