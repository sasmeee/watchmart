<?php
include '../utils/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstName = $_POST['first-name'];
    $lastName = $_POST['last-name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $location = $_POST['location'];

    if (empty($firstName) || empty($lastName) || empty($email) || empty($username) || empty($password) || empty($dob) || empty($gender) || empty($location)) {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'All fields are required!';
        header("Location: ../register.php");
        exit();
    } else {
        $checkSql = "SELECT id FROM users WHERE email = ? OR username = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ss", $email, $username);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $_SESSION['status'] = 'error';
            $_SESSION['msg'] = 'Email or Username already exists!';
            $checkStmt->close();
            $conn->close();
            header("Location: ../register.php");
            exit();
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $name = $firstName . ' ' . $lastName;

            $sql = "INSERT INTO users (name, email, username, password, date_of_birth, gender, location) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssis", $name, $email, $username, $hashedPassword, $dob, $gender, $location);

            if ($stmt->execute()) {
                $_SESSION['status'] = 'success';
                $_SESSION['msg'] = 'User registered successfully!';
                $stmt->close();
                $conn->close();
                header("Location: ../login.php");
                exit();
            } else {
                $_SESSION['status'] = 'error';
                $_SESSION['msg'] = 'Failed to register user. Please try again.';
                $stmt->close();
                $conn->close();
                header("Location: ../register.php");
                exit();
            }
        }
    }
} else {
    header("Location: ../register.php");
    exit();
}
