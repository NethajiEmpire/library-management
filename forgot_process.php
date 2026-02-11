<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $resend = isset($_POST['resend']) ? true : false;

    if (empty($email)) {
        echo "Please enter your email address";
        exit();
    }

    try {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id, username FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            echo "email_not_found";
            exit();
        }

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $stmt = $pdo->prepare("DELETE FROM password_resets WHERE email = ?");
        $stmt->execute([$email]);

        $stmt = $pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$email, $token, $expires]);

        $resetLink = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token;

        $subject = "Password Reset Request - LibraManage";
        $message = "
        <html>
        <head>
            <title>Password Reset Request</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .button { display: inline-block; padding: 12px 24px; background: #2575fc; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
                .warning { color: #e74c3c; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>LibraManage - Password Reset</h2>
                </div>
                <div class='content'>
                    <h3>Hello " . htmlspecialchars($user['username']) . ",</h3>
                    <p>You requested a password reset for your LibraManage account.</p>
                    <p>Click the button below to reset your password:</p>
                    <p style='text-align: center; margin: 30px 0;'>
                        <a href='$resetLink' class='button'>Reset Password</a>
                    </p>
                    <p>Or copy and paste this link in your browser:</p>
                    <p style='background: white; padding: 10px; border-radius: 5px; word-break: break-all;'>
                        $resetLink
                    </p>
                    <p class='warning'>⚠️ This link will expire in 1 hour.</p>
                    <p>If you didn't request this password reset, please ignore this email.</p>
                    <p>Best regards,<br>The LibraManage Team</p>
                </div>
            </div>
        </body>
        </html>
        ";

        file_put_contents('reset_emails/' . $email . '_' . time() . '.html', $message);

        echo "success";
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
} else {
    header("Location: forgot_password.php");
    exit();
}
