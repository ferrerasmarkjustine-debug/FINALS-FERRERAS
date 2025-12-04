<?php

include 'functions/db.php';

function findUser($username, $password) {
    $conn = Connect();

    // Fetch user by username
    $query = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $stmt->close();
    $conn->close();

    if (!$user) {
        return false; // Username not found
    }

    // Verify password
    if ($password === $user['password']) {
        return $user; // Login success
    } else {
        return false; // Invalid password
    }
}