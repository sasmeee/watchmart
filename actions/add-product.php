<?php
include '../utils/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $prodId = $_POST['product_id'] ?? '';
    $prodName = $_POST['product_name'] ?? '';
    $prodImage = $_POST['product_image'] ?? '';
    $prodPrice = $_POST['product_price'] ?? '';

    if (empty($prodId) || empty($prodName) || empty($prodImage) || empty($prodPrice)) {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'All fields are required!';
    } else {
        $sql = "INSERT INTO products (prodId, prodName, prodImage, prodPrice) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssd", $prodId, $prodName, $prodImage, $prodPrice);

        if ($stmt->execute()) {
            $_SESSION['status'] = 'success';
            $_SESSION['msg'] = 'Product added successfully!';
        } else {
            $_SESSION['status'] = 'error';
            $_SESSION['msg'] = 'Failed to add product. Please try again.';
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
