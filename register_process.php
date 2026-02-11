<?php
// register_process.php - Alternative without urlencode
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    // Validate passwords match
    if ($password !== $confirmPassword) {
        $_SESSION['register_error'] = "Passwords do not match!";
        header("Location: register.php");
        exit();
    }

    // Hash Password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        $check = $pdo->prepare("SELECT id FROM users WHERE username=?");
        $check->execute([$username]);

        if ($check->rowCount() > 0) {
            $_SESSION['register_error'] = "Username already exists! Please choose a different username.";
            header("Location: register.php");
            exit();
        }

        // Insert User
        $stmt = $pdo->prepare("INSERT INTO users(username, password) VALUES(?, ?)");
        $stmt->execute([$username, $hashedPassword]);

        $_SESSION['register_success'] = "Registration Successful! You can now login.";
        header("Location: register.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['register_error'] = "Database error: " . $e->getMessage();
        header("Location: register.php");
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}
