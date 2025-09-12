<?php

include "../utils/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    $checkEmailQuery = "SELECT * FROM subscribers WHERE email = ?";
    $stmt = $conn->prepare($checkEmailQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $insertQuery = "INSERT INTO subscribers (email) VALUES (?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("s", $email);

        $stmt->execute();
    }

    $stmt->close();
    $conn->close();

    $redirect = $_SERVER['HTTP_REFERER'] ?? '/';
    header("Location: $redirect");
    exit();
}
