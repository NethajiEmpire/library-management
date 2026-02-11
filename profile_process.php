<?php
require "session_check.php";
require "db.php";

// Get user ID from session
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id && isset($_SESSION['user'])) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$_SESSION['user']]);
    $user_data = $stmt->fetch();
    $user_id = $user_data['id'] ?? null;
    $_SESSION['user_id'] = $user_id;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'update_profile':
        $full_name = $_POST['full_name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';

        try {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
            $result = $stmt->execute([$full_name, $email, $phone, $address, $user_id]);

            if ($result) {
                // Log activity
                $ip = $_SERVER['REMOTE_ADDR'] ?? '';
                $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
                $log = $pdo->prepare("INSERT INTO user_activity (user_id, action_type, action_description, ip_address, user_agent) VALUES (?, 'profile_update', 'Updated profile information', ?, ?)");
                $log->execute([$user_id, $ip, $user_agent]);

                echo "success:Profile updated successfully|user_id:" . $user_id;
            } else {
                echo "error:Failed to update profile";
            }
        } catch (PDOException $e) {
            echo "error:Database error - " . $e->getMessage();
        }
        break;

    case 'change_password':
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';

        // Get current password hash
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if ($user && password_verify($current_password, $user['password'])) {
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $result = $stmt->execute([$new_password_hash, $user_id]);

            if ($result) {
                // Log activity
                $ip = $_SERVER['REMOTE_ADDR'] ?? '';
                $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
                $log = $pdo->prepare("INSERT INTO user_activity (user_id, action_type, action_description, ip_address, user_agent) VALUES (?, 'password_change', 'Changed password', ?, ?)");
                $log->execute([$user_id, $ip, $user_agent]);

                echo "success:Password changed successfully";
            } else {
                echo "error:Failed to change password";
            }
        } else {
            echo "error:Current password is incorrect";
        }
        break;

    case 'upload_avatar':
        if (isset($_FILES['avatar'])) {
            $upload_dir = 'uploads/avatars/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $file_name = 'avatar_' . $user_id . '_' . time() . '.' . $file_extension;
            $target_path = $upload_dir . $file_name;

            // Validate file type
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array(strtolower($file_extension), $allowed_types)) {
                echo "error:Only JPG, PNG, and GIF files are allowed";
                break;
            }

            // Validate file size (max 2MB)
            if ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
                echo "error:File size must be less than 2MB";
                break;
            }

            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target_path)) {
                $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                $stmt->execute([$target_path, $user_id]);

                // Log activity
                $ip = $_SERVER['REMOTE_ADDR'] ?? '';
                $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
                $log = $pdo->prepare("INSERT INTO user_activity (user_id, action_type, action_description, ip_address, user_agent) VALUES (?, 'avatar_update', 'Updated profile picture', ?, ?)");
                $log->execute([$user_id, $ip, $user_agent]);

                echo "success:Avatar uploaded successfully|avatar:" . $target_path;
            } else {
                echo "error:Failed to upload avatar";
            }
        } else {
            echo "error:No file uploaded";
        }
        break;

    case 'get_activity':
        $stmt = $pdo->prepare("SELECT * FROM user_activity WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
        $stmt->execute([$user_id]);
        $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $output = "success:Activities retrieved";
        foreach ($activities as $activity) {
            $output .= "|id:" . $activity['id'];
            $output .= "|type:" . $activity['action_type'];
            $output .= "|desc:" . $activity['action_description'];
            $output .= "|ip:" . $activity['ip_address'];
            $output .= "|time:" . $activity['created_at'];
        }
        echo $output;
        break;

    case 'get_statistics':
        // Get total books added by user
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM books WHERE created_by = ?");
        $stmt->execute([$user_id]);
        $books_added = $stmt->fetch()['total'];

        // Get books edited
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM books WHERE last_edited_by = ?");
        $stmt->execute([$user_id]);
        $books_edited = $stmt->fetch()['total'];

        // Get total sessions
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM user_sessions WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $total_sessions = $stmt->fetch()['total'];

        // Get active days
        $stmt = $pdo->prepare("SELECT COUNT(DISTINCT DATE(login_time)) as total FROM user_sessions WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $active_days = $stmt->fetch()['total'];

        echo "success:Statistics retrieved|books_added:" . $books_added . "|books_edited:" . $books_edited . "|total_sessions:" . $total_sessions . "|active_days:" . $active_days;
        break;

    case 'update_settings':
        $notification_email = $_POST['notification_email'] ?? 'on';
        $email_digest = $_POST['email_digest'] ?? 'weekly';
        $language = $_POST['language'] ?? 'en';
        $items_per_page = $_POST['items_per_page'] ?? '20';

        try {
            // Update or insert settings
            $settings = [
                'notification_email' => $notification_email,
                'email_digest' => $email_digest,
                'language' => $language,
                'items_per_page' => $items_per_page
            ];

            foreach ($settings as $key => $value) {
                $stmt = $pdo->prepare("INSERT INTO user_settings (user_id, setting_key, setting_value) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$user_id, $key, $value, $value]);
            }

            echo "success:Settings updated successfully";
        } catch (PDOException $e) {
            echo "error:Failed to update settings";
        }
        break;

    case 'record_login':
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $session_token = session_id();

        $stmt = $pdo->prepare("INSERT INTO user_sessions (user_id, session_token, ip_address, user_agent) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $session_token, $ip, $user_agent]);
        echo "success:Login recorded";
        break;

    default:
        echo "error:Invalid action";
        break;
}
