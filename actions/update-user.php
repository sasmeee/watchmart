<?php
session_start();
include '../utils/db.php';

if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = intval($_POST['user_id']);
    $name = trim($_POST['name']);
    $dob = $_POST['dob'];
    $genderValue = isset($_POST['gender']) ? intval($_POST['gender']) : null;

    if (empty($name) || empty($dob) || $genderValue === null) {
        $_SESSION['msg'] = "All fields are required!";
        $_SESSION['status'] = "error";
        header("Location: ../dashboard.php");
        exit();
    }

    $stmt = $conn->prepare("UPDATE users 
                            SET name = ?, date_of_birth = ?, gender = ? 
                            WHERE id = ?");
    $stmt->bind_param("ssii", $name, $dob, $genderValue, $userId);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "Profile updated successfully!";
        $_SESSION['status'] = "success";
    } else {
        $_SESSION['msg'] = "Error updating profile. Please try again.";
        $_SESSION['status'] = "error";
    }

    $stmt->close();
    $conn->close();

    header("Location: ../dashboard.php");
    exit();
} else {
    header("Location: ../dashboard.php");
    exit();
}
