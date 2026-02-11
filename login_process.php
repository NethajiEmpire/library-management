<?php
// session_start();
// require "db.php";

// $username = $_POST['username'];
// $password = $_POST['password'];

// $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
// $stmt->execute([$username]);
// $user = $stmt->fetch();

// if($user && password_verify($password, $user['password'])){
//     $_SESSION['user'] = $user['username'];
//     header("Location: index.php");
// }else{
//     echo "Invalid Login";
// }

session_start();
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']) ? true : false;

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if($user && password_verify($password, $user['password'])){
            // Set session
            $_SESSION['user'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            
            // Set remember me cookie if checked
            if ($remember) {
                $cookie_name = "remember_user";
                $cookie_value = $user['username'];
                setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
            }
            
            header("Location: dashboard.php");
            exit();
        } else {
            header("Location: login.php?error=InvalidLogin");
            exit();
        }
    } catch (PDOException $e) {
        header("Location: login.php?error=DatabaseError");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}