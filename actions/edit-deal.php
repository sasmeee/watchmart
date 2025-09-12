<?php
include '../utils/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slot_id = intval($_POST['slot_id']);
    $product_id = !empty($_POST['product_id']) ? intval($_POST['product_id']) : null;
    $discount = floatval($_POST['discount_percentage']);

    if ($product_id !== null) {
        $checkStmt = $conn->prepare("SELECT id FROM best_deals WHERE product_id = ? AND id != ?");
        $checkStmt->bind_param("ii", $product_id, $slot_id);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $_SESSION['status'] = 'error';
            $_SESSION['msg'] = 'This product is already in the deals list!';
            header("Location: ../admin.php");
            exit();
        }
    }

    $stmt = $conn->prepare("UPDATE best_deals SET product_id = ?, discount_percentage = ? WHERE id = ?");
    $stmt->bind_param("idi", $product_id, $discount, $slot_id);

    if ($stmt->execute()) {
        $_SESSION['status'] = 'success';
        $_SESSION['msg'] = 'Deal updated successfully!';
    } else {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'Failed to update deal.';
    }
    header("Location: ../admin.php");
    exit();
}
