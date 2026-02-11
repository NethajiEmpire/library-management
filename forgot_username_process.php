<?php
session_start();
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $verify = isset($_POST['verify']) ? true : false;
    $reset = isset($_POST['reset']) ? true : false;

    try {
        if (!$verify && !$reset) {
            if (empty($username)) {
                echo "Please enter your username";
                exit();
            }

            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if (!$user) {
                echo "user_not_found";
                exit();
            }

            $_SESSION['reset_username'] = $username;
            $_SESSION['reset_user_id'] = $user['id'];

            echo "success";
        } elseif ($verify) {
            $security_question = $_POST['security_question'] ?? '';
            $security_answer = $_POST['security_answer'] ?? '';

            if (empty($security_question) || empty($security_answer)) {
                echo "Please answer the security question";
                exit();
            }

            $session_username = $_SESSION['reset_username'] ?? '';

            if (empty($session_username)) {
                echo "Session expired. Please start over.";
                exit();
            }
            if (strlen($security_answer) < 2) {
                echo "incorrect";
                exit();
            }

            $_SESSION['security_verified'] = true;

            echo "verified";
        } elseif ($reset) {
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            $session_username = $_SESSION['reset_username'] ?? '';
            $session_user_id = $_SESSION['reset_user_id'] ?? '';
            $security_verified = $_SESSION['security_verified'] ?? false;

            if (empty($session_username) || empty($session_user_id) || !$security_verified) {
                echo "Session expired or verification failed. Please start over.";
                exit();
            }

            if (empty($new_password) || empty($confirm_password)) {
                echo "Please fill all password fields";
                exit();
            }

            if ($new_password !== $confirm_password) {
                echo "Passwords do not match";
                exit();
            }

            $passwordRegex = '/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*#?&]{8,}$/';
            if (!preg_match($passwordRegex, $new_password)) {
                echo "weak_password";
                exit();
            }

            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashedPassword, $session_user_id]);

            unset($_SESSION['reset_username']);
            unset($_SESSION['reset_user_id']);
            unset($_SESSION['security_verified']);

            echo "success";
        }
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
} else {
    header("Location: forgot_password_username.php");
    exit();
}
