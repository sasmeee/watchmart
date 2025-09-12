<?php
include '../utils/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slot_id = intval($_POST['slot_id']);

    $stmt = $conn->prepare("UPDATE best_deals SET product_id = NULL, discount_percentage = 0 WHERE id = ?");
    $stmt->bind_param("i", $slot_id);

    if ($stmt->execute()) {
        $_SESSION['status'] = 'success';
        $_SESSION['msg'] = 'Deal removed successfully!';
    } else {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'Failed to remove deal.';
    }
    header("Location: ../admin.php");
    exit();
}
