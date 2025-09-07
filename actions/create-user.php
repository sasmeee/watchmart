<?php
include '../utils/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstName = trim($_POST['first-name'] ?? '');
    $lastName  = trim($_POST['last-name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $username  = trim($_POST['username'] ?? '');
    $password  = trim($_POST['password'] ?? '');
    $dob       = $_POST['dob'] ?? null;
    $gender    = $_POST['gender'] ?? '';
    $location  = $_POST['location'] ?? '';
    $role      = 0;

    $genderValue = null;
    if ($gender === 'male') {
        $genderValue = 1;
    } elseif ($gender === 'female') {
        $genderValue = 0;
    }

    if (
        empty($firstName) || empty($lastName) || empty($email) ||
        empty($username) || empty($password) || empty($dob) ||
        $genderValue === null || empty($location)
    ) {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'All fields are required!';
    } else {
        $fullName = $firstName . ' ' . $lastName;
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // check if username or email already exists
        $checkSql = "SELECT email, username FROM users WHERE email = ? OR username = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ss", $email, $username);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        $emailExists = false;
        $usernameExists = false;

        while ($row = $checkResult->fetch_assoc()) {
            if ($row['email'] === $email) {
                $emailExists = true;
            }
            if ($row['username'] === $username) {
                $usernameExists = true;
            }
        }

        $checkStmt->close();

        if ($emailExists && $usernameExists) {
            $_SESSION['status'] = 'error';
            $_SESSION['msg'] = 'Email and Username already exist!';
        } elseif ($emailExists) {
            $_SESSION['status'] = 'error';
            $_SESSION['msg'] = 'Email already exists!';
        } elseif ($usernameExists) {
            $_SESSION['status'] = 'error';
            $_SESSION['msg'] = 'Username already exists!';
        } else {
            $sql = "INSERT INTO users (name, email, username, password, date_of_birth, gender, location, role) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssssi", $fullName, $email, $username, $hashedPassword, $dob, $genderValue, $location, $role);

            if ($stmt->execute()) {
                $_SESSION['status'] = 'success';
                $_SESSION['msg'] = 'Account created successfully! You can now login.';
            } else {
                $_SESSION['status'] = 'error';
                $_SESSION['msg'] = 'Failed to create account. Please try again.';
            }

            $stmt->close();
        }
    }

    $conn->close();
    header("Location: ../login.php");
    exit();
} else {
    header("Location: ../register.php");
    exit();
}
