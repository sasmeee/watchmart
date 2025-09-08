<?php
include '../utils/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $_SESSION['status'] = 'error';
        $_SESSION['msg'] = 'Please enter both username and password!';
    } else {
        $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                // store session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] == 0) {
                    $_SESSION['status'] = 'success';
                    $_SESSION['msg'] = 'Login successful! Welcome, ' . $user['username'];
                    header("Location: ../dashboard.php");
                } else {
                    $_SESSION['status'] = 'success';
                    $_SESSION['msg'] = 'Login successful! Welcome, ' . $user['username'];
                    header("Location: ../admin.php");
                }

                $stmt->close();
                $conn->close();
                exit();
            } else {
                $_SESSION['status'] = 'error';
                $_SESSION['msg'] = 'Invalid password!';
            }
        } else {
            $_SESSION['status'] = 'error';
            $_SESSION['msg'] = 'User not found!';
        }

        $stmt->close();
    }

    $conn->close();
    header("Location: ../login.php");
    exit();
} else {
    header("Location: ../login.php");
    exit();
}
