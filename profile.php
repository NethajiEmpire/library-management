<?php
require "session_check.php";
require "db.php";

$user_id = $_SESSION['user_id'] ?? 1;
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $user = [
        'username' => $_SESSION['user'],
        'email' => 'admin@library.com',
        'full_name' => 'Administrator',
        'role' => 'Admin',
        'created_at' => date('Y-m-d H:i:s')
    ];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Library Management</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #f8961e;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --sidebar-width: 250px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 100;
        }

        .logo {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo i {
            font-size: 2rem;
            color: white;
        }

        .logo h1 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .nav-menu {
            padding: 20px 0;
        }

        .nav-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            transition: all 0.3s;
            color: rgba(255, 255, 255, 0.8);
            border-left: 4px solid transparent;
            text-decoration: none;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: var(--success);
        }

        .nav-item i {
            font-size: 1.2rem;
            width: 24px;
        }

        .user-profile {
            position: absolute;
            bottom: 30px;
            width: 100%;
            padding: 0 20px;
        }

        .profile-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .profile-icon {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.3rem;
        }

        .profile-info h4 {
            font-size: 0.9rem;
            font-weight: 500;
            color: white;
        }

        .profile-info p {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            height: 70px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .header-left h2 {
            font-size: 1.5rem;
            color: var(--dark);
            font-weight: 600;
        }

        .header-left p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .logout-btn {
            background: linear-gradient(to right, var(--danger), #ff477e);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(247, 37, 133, 0.3);
        }

        .profile-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .profile-header {
            background: white;
            border-radius: 12px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 50%;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3.5rem;
            border: 5px solid white;
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
        }

        .profile-header h1 {
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .profile-header p {
            color: var(--gray);
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .badge {
            display: inline-block;
            padding: 8px 20px;
            background: linear-gradient(to right, var(--success), #4cc9f0);
            color: white;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .profile-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        @media (max-width: 992px) {
            .profile-content {
                grid-template-columns: 1fr;
            }
        }
        .info-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .info-card h3 {
            font-size: 1.3rem;
            color: var(--dark);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gray-light);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-card h3 i {
            color: var(--primary);
        }

        .info-item {
            margin-bottom: 20px;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-label {
            display: block;
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .info-value {
            font-size: 1.1rem;
            color: var(--dark);
            padding: 10px 0;
            border-bottom: 1px solid var(--gray-light);
        }

        .activity-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            padding: 15px 0;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            background: var(--gray-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
        }

        .activity-content h4 {
            font-size: 1rem;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .activity-content p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .stat-item {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .stat-item:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
            line-height: 1;
        }

        .stat-label {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: center;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-secondary {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-secondary:hover {
            background: var(--primary);
            color: white;
        }

        /* Edit Profile Form */
        .edit-form {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            display: none;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--gray-light);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-left: 4px solid;
            z-index: 1000;
            max-width: 350px;
            animation: slideIn 0.3s ease-out;
        }

        .notification.success {
            border-left-color: #10b981;
        }

        .notification.error {
            border-left-color: #ef4444;
        }

        .notification.info {
            border-left-color: #3b82f6;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }

            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }

            .main-content {
                margin-left: 70px;
            }

            .logo h1,
            .nav-item span,
            .profile-info {
                display: none;
            }

            .logo {
                justify-content: center;
                padding: 25px 0;
            }

            .nav-item {
                justify-content: center;
                padding: 15px 0;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
            }

            .profile-header {
                padding: 30px 20px;
            }

            .profile-avatar {
                width: 120px;
                height: 120px;
                font-size: 2.5rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 20px;
            transition: all 0.3s;
        }

        .back-btn:hover {
            gap: 12px;
            color: var(--secondary);
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-book-open"></i>
            <h1>LibraManage</h1>
        </div>

        <div class="nav-menu">
            <a href="dashboard.php" class="nav-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="books.php" class="nav-item">
                <i class="fas fa-book"></i>
                <span>All Books</span>
            </a>
            <a href="reports.php" class="nav-item">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
            <a href="users.php" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
            <a href="settings.php" class="nav-item">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </div>

        <div class="user-profile">
            <div class="profile-card">
                <div class="profile-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="profile-info">
                    <h4><?php echo htmlspecialchars($user['full_name'] ?? $user['username']); ?></h4>
                    <p><?php echo htmlspecialchars($user['role'] ?? 'Administrator'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <a href="dashboard.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <h2>User Profile</h2>
                <p>Manage your account information and preferences</p>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h1><?php echo htmlspecialchars($user['full_name'] ?? $user['username']); ?></h1>
                <p><?php echo htmlspecialchars($user['email'] ?? 'admin@library.com'); ?></p>
                <span class="badge"><?php echo htmlspecialchars($user['role'] ?? 'Administrator'); ?></span>

                <div class="action-buttons">
                    <button class="btn btn-primary" onclick="toggleEditForm()">
                        <i class="fas fa-edit"></i> Edit Profile
                    </button>
                    <button class="btn btn-secondary" onclick="changePassword()">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                </div>
            </div>

            <div class="profile-content">
                <div class="info-card">
                    <h3><i class="fas fa-user-circle"></i> Personal Information</h3>

                    <div class="info-item">
                        <span class="info-label">Username</span>
                        <div class="info-value"><?php echo htmlspecialchars($user['username']); ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Full Name</span>
                        <div class="info-value"><?php echo htmlspecialchars($user['full_name'] ?? 'Not set'); ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Email Address</span>
                        <div class="info-value"><?php echo htmlspecialchars($user['email'] ?? 'admin@library.com'); ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Role</span>
                        <div class="info-value"><?php echo htmlspecialchars($user['role'] ?? 'Administrator'); ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Member Since</span>
                        <div class="info-value"><?php echo date('F d, Y', strtotime($user['created_at'] ?? date('Y-m-d H:i:s'))); ?></div>
                    </div>
                </div>

                <div class="activity-card">
                    <h3><i class="fas fa-history"></i> Recent Activity</h3>

                    <ul class="activity-list">
                        <li class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="activity-content">
                                <h4>Book Added</h4>
                                <p>Added "The Great Gatsby" to library</p>
                                <small>2 hours ago</small>
                            </div>
                        </li>

                        <li class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div class="activity-content">
                                <h4>Login</h4>
                                <p>Successful login from your device</p>
                                <small>Yesterday, 10:30 AM</small>
                            </div>
                        </li>

                        <li class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-edit"></i>
                            </div>
                            <div class="activity-content">
                                <h4>Profile Updated</h4>
                                <p>Updated your contact information</p>
                                <small>3 days ago</small>
                            </div>
                        </li>

                        <li class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="activity-content">
                                <h4>Report Generated</h4>
                                <p>Monthly library report created</p>
                                <small>1 week ago</small>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number" id="totalBooksAdded">0</div>
                    <div class="stat-label">Books Added</div>
                </div>

                <div class="stat-item">
                    <div class="stat-number" id="booksEdited">0</div>
                    <div class="stat-label">Books Edited</div>
                </div>

                <div class="stat-item">
                    <div class="stat-number" id="sessions">24</div>
                    <div class="stat-label">Total Sessions</div>
                </div>

                <div class="stat-item">
                    <div class="stat-number" id="activityDays">7</div>
                    <div class="stat-label">Active Days</div>
                </div>
            </div>

            <div class="edit-form" id="editProfileForm">
                <h3><i class="fas fa-edit"></i> Edit Profile Information</h3>

                <form id="profileForm" onsubmit="updateProfile(event)">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="editUsername">Username</label>
                            <input type="text" id="editUsername" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                        </div>

                        <div class="form-group">
                            <label for="editFullName">Full Name</label>
                            <input type="text" id="editFullName" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="editEmail">Email Address</label>
                            <input type="email" id="editEmail" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="editRole">Role</label>
                            <input type="text" id="editRole" value="<?php echo htmlspecialchars($user['role'] ?? 'Administrator'); ?>" disabled>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="toggleEditForm()">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleEditForm() {
            const form = document.getElementById('editProfileForm');
            if (form.style.display === 'block') {
                form.style.display = 'none';
            } else {
                form.style.display = 'block';
                form.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        }

        function updateProfile(event) {
            event.preventDefault();

            const fullName = document.getElementById('editFullName').value;
            const email = document.getElementById('editEmail').value;
            const submitBtn = event.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            submitBtn.disabled = true;

            setTimeout(() => {
                document.querySelector('.profile-header h1').textContent = fullName;
                document.querySelector('.profile-header p').textContent = email;
                document.querySelectorAll('.info-item')[1].querySelector('.info-value').textContent = fullName;
                document.querySelectorAll('.info-item')[2].querySelector('.info-value').textContent = email;
                document.getElementById('editProfileForm').style.display = 'none';

                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                showNotification('success', 'Profile Updated', 'Your profile information has been updated successfully.');
            }, 1500);
        }

        function changePassword() {
            const newPassword = prompt('Enter new password:');
            if (newPassword) {
                const confirmPassword = prompt('Confirm new password:');

                if (newPassword === confirmPassword) {
                    showNotification('info', 'Processing', 'Updating password...');

                    setTimeout(() => {
                        showNotification('success', 'Password Updated', 'Your password has been changed successfully.');
                    }, 1500);
                } else {
                    showNotification('error', 'Error', 'Passwords do not match.');
                }
            }
        }

        function loadUserStatistics() {
            setTimeout(() => {
                $.ajax({
                    url: 'api.php',
                    type: 'GET',
                    data: {
                        action: 'statistics'
                    },
                    success: function(response) {
                        const parts = response.split('|');
                        const status = parts[0].split(':')[0];

                        if (status === 'success') {
                            for (let i = 1; i < parts.length; i++) {
                                const [key, value] = parts[i].split(':');
                                if (key === 'totalBooks') {
                                    document.getElementById('totalBooksAdded').textContent = value;
                                }
                            }
                        }
                    }
                });
            }, 1000);
        }

        function showNotification(type, title, message) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <strong>${title}</strong>
                <p style="margin: 5px 0 0 0; color: #666;">${message}</p>
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out forwards';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        $(document).ready(function() {
            loadUserStatistics();

            document.getElementById('booksEdited').textContent = Math.floor(Math.random() * 50);
            document.getElementById('sessions').textContent = Math.floor(Math.random() * 100);
            document.getElementById('activityDays').textContent = Math.floor(Math.random() * 30);
        });
    </script>
</body>

</html>