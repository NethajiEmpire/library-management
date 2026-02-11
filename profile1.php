<?php
require "session_check.php";

require "db.php";

$username = $_SESSION['user'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$userData) {
    $userData = [
        'full_name' => $_SESSION['user'],
        'email' => 'user@library.com',
        'phone' => 'Not set',
        'role' => 'Administrator',
        'department' => 'Library Administration',
        'join_date' => date('Y-m-d')
    ];
}

$totalBooksAdded = $pdo->query("SELECT COUNT(*) as count FROM books WHERE added_by = '$username'")->fetch()['count'];
$totalBooksEdited = $pdo->query("SELECT COUNT(*) as count FROM books WHERE last_edited_by = '$username'")->fetch()['count'];
$totalUsersManaged = $pdo->query("SELECT COUNT(*) as count FROM users WHERE created_by = '$username'")->fetch()['count'];

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Library Management</title>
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

        /* Sidebar */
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

        .user-profile-sidebar {
            position: absolute;
            bottom: 30px;
            width: 100%;
            padding: 0 20px;
        }

        .profile-card-sidebar {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s;
        }

        .profile-card-sidebar.active {
            background: rgba(255, 255, 255, 0.2);
            border-color: var(--success);
        }

        .profile-icon-sidebar {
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

        .profile-info-sidebar h4 {
            font-size: 0.9rem;
            font-weight: 500;
            color: white;
        }

        .profile-info-sidebar p {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
        }

        /* Header */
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

        .back-btn {
            background: var(--gray-light);
            color: var(--gray);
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

        .back-btn:hover {
            background: #dee2e6;
            transform: translateY(-2px);
        }

        /* Profile Container */
        .profile-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Profile Header */
        .profile-header {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .profile-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 120px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            z-index: 1;
        }

        .profile-header-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid white;
            overflow: hidden;
            background: white;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .profile-avatar-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3.5rem;
        }

        .avatar-edit-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
            cursor: pointer;
            border-radius: 50%;
        }

        .profile-avatar:hover .avatar-edit-overlay {
            opacity: 1;
        }

        .avatar-edit-overlay i {
            color: white;
            font-size: 1.5rem;
        }

        .profile-info-header {
            flex: 1;
        }

        .profile-info-header h1 {
            font-size: 2.2rem;
            color: white;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .profile-info-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .profile-badges {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .badge-admin {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .badge-status {
            background: rgba(76, 201, 240, 0.2);
            color: white;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(76, 201, 240, 0.3);
        }

        .profile-actions {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-edit {
            background: white;
            color: var(--primary);
        }

        .btn-edit:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-settings {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-settings:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        /* Profile Content */
        .profile-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        /* Profile Details Card */
        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s;
        }

        .profile-card:hover {
            transform: translateY(-5px);
        }

        .profile-card h3 {
            font-size: 1.3rem;
            color: var(--dark);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gray-light);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-card h3 i {
            color: var(--primary);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-item {
            margin-bottom: 20px;
        }

        .info-item label {
            display: block;
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .info-item .value {
            font-size: 1.1rem;
            color: var(--dark);
            font-weight: 500;
            padding: 8px 0;
            border-bottom: 1px solid var(--gray-light);
        }

        /* Editable Info Item */
        .info-item.editable {
            cursor: pointer;
            position: relative;
        }

        .info-item.editable:hover .value {
            color: var(--primary);
            background: #f8f9fa;
            border-radius: 5px;
            padding-left: 10px;
        }

        .info-item.editable:hover::after {
            content: '✎';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 1rem;
        }

        /* Activity Card */
        .activity-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            grid-column: span 2;
        }

        .activity-list {
            margin-top: 20px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid var(--gray-light);
            transition: all 0.3s;
            cursor: pointer;
        }

        .activity-item:hover {
            background: #f8f9fa;
            border-radius: 8px;
            transform: translateX(5px);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #e3f2fd;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.2rem;
            margin-right: 15px;
        }

        .activity-info {
            flex: 1;
        }

        .activity-info h4 {
            font-size: 1rem;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .activity-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .activity-time {
            color: var(--gray);
            font-size: 0.85rem;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .stat-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            background: var(--primary-light);
        }

        .stat-item:hover .stat-number {
            color: white;
        }

        .stat-item:hover .stat-label {
            color: rgba(255, 255, 255, 0.9);
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 5px;
            transition: color 0.3s;
        }

        .stat-label {
            color: var(--gray);
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        /* Edit Profile Modal - Always Visible for Design */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
        }

        .modal-content {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 90%;
            animation: modalAppear 0.3s ease-out;
        }

        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 1.5rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--gray);
            cursor: pointer;
            transition: color 0.3s;
        }

        .modal-close:hover {
            color: var(--danger);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--gray-light);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-primary {
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            flex: 1;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-secondary {
            background: var(--gray-light);
            color: var(--gray);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            flex: 1;
            transition: all 0.3s;
        }

        .btn-secondary:hover {
            background: #dee2e6;
        }

        /* Design Preview Indicator */
        .design-preview {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--primary);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            z-index: 10001;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }

            .main-content {
                margin-left: 70px;
            }

            .logo h1,
            .nav-item span,
            .profile-info-sidebar {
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
            .profile-content {
                grid-template-columns: 1fr;
            }

            .activity-card {
                grid-column: span 1;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .profile-header-content {
                flex-direction: column;
                text-align: center;
            }

            .profile-actions {
                justify-content: center;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 15px;
            }

            .header {
                flex-direction: column;
                height: auto;
                padding: 15px;
                gap: 15px;
            }

            .profile-header {
                padding: 30px 20px;
            }

            .profile-actions {
                flex-direction: column;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="design-preview">
        <i class="fas fa-palette"></i> Profile Page Design Preview
    </div>

    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-book-open"></i>
            <h1>LibraManage</h1>
        </div>

        <div class="nav-menu">
            <a href="#" class="nav-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-book"></i>
                <span>All Books</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </div>

        <div class="user-profile-sidebar">
            <div class="profile-card-sidebar active">
                <div class="profile-icon-sidebar">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="profile-info-sidebar">
                    <h4><?php echo htmlspecialchars($_SESSION['user']); ?></h4>
                    <p>Currently Viewing</p>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <h2>User Profile</h2>
                <p>View and manage your account information</p>
            </div>
            <a href="#" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-header-content">
                    <div class="profile-avatar">
                        <div class="profile-avatar-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                        <!-- <div class="avatar-edit-overlay" onclick="document.getElementById('editProfileModal').style.display='flex'">
                            <i class="fas fa-camera"></i>
                        </div> -->
                        <div class="avatar-edit-overlay" onclick="showEditModel()">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                    <div class="profile-info-header">
                        <!-- <h1>John Doe</h1> -->
                        <h1><?php echo htmlspecialchars($userdata['full_name'] ?? $_SESSION['user']);  ?></h1>
                        <!-- <p>Senior Library Administrator</p> -->
                        <p><?php echo htmlspecialchars($userdata['role'] ?? 'Administrator'); ?></p>
                        <div class="profile-badges">
                            <span class="badge badge-admin">
                                <!-- <i class="fas fa-shield-alt"></i> Administrator -->
                                <i><?php echo htmlspecialchars($userdata['role'] ?? 'Administrator'); ?></i>
                            </span>
                            <span class="badge badge-status">
                                <i class="fas fa-circle"></i> Active
                            </span>
                        </div>
                        <div class="profile-actions">
                            <!-- <button class="btn btn-edit" onclick="document.getElementById('editProfileModal').style.display='flex'">
                                <i class="fas fa-edit"></i> Edit Profile
                            </button> -->
                            <!-- <button class="btn btn-settings">
                                <i class="fas fa-cog"></i> Account Settings
                            </button> -->

                            <button class="btn btn-edit" onclick="showEditModal()">
                                <i class="fas fa-edit"></i> Edit Profile
                            </button>

                            <button class="btn btn-settings" onclick="showSettingModal()">
                                <i class="fas fa-cog"></i> Account Settings
                            </button>

                        </div>
                    </div>
                </div>
            </div>

            <div class="profile-content">
                <div class="profile-card">
                    <h3><i class="fas fa-user-circle"></i> Personal Information</h3>
                    <div class="info-grid">
                        <div class="info-item editable" onclick="editField('full_name')">
                            <label>Full Name</label>
                            <!-- <div class="value">John Michael Doe</div> -->
                            <div class="value"><?php echo htmlspecialchars($userdata['full_name'] ?? $_SESSION['user']); ?></div>
                        </div>
                        <div class="info-item editable" onclick="editField('email')">
                            <label>Email Address</label>
                            <!-- <div class="value">john.doe@library.com</div> -->
                            <div class="value"><?php echo htmlspecialchars($userdata['email'] ?? 'Not set'); ?></div>

                        </div>
                        <div class="info-item editable" onclick="editField('phone')">
                            <label>Phone Number</label>
                            <!-- <div class="value">+1 (555) 123-4567</div> -->
                            <div class="value"><?php echo htmlspecialchars($userdata['phone'] ?? 'Not set'); ?></div>

                        </div>
                        <div class="info-item">
                            <label>Employee ID</label>
                            <!-- <div class="value">LIB-ADM-2023-001</div> -->
                            <div class="value"><?php echo htmlspecialchars($userdata['employee_id'] ?? 'LIB-' . strtoupper(substr($_SESSION['user'], 0, 3)) . '-001'); ?></div>

                        </div>
                        <div class="info-item editable" onclick="editField('department')">
                            <label>Department</label>
                            <!-- <div class="value">Library Administration</div> -->
                            <div class="value"><?php echo htmlspecialchars($userdata['department'] ?? 'Library Administration'); ?></div>
                        </div>
                        <div class="info-item">
                            <label>Join Date</label>
                            <!-- <div class="value">January 15, 2023</div> -->
                            <div class="value"><?php echo date('F d, Y', strtotime($userdata['join_date'] ?? date('Y-m-d'))); ?></div>

                        </div>
                    </div>
                </div>

                <div class="profile-card">
                    <h3><i class="fas fa-key"></i> Account Information</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Username</label>
                            <div class="value">johndoe_admin</div>
                        </div>
                        <div class="info-item">
                            <label>Role</label>
                            <div class="value">System Administrator</div>
                        </div>
                        <div class="info-item">
                            <label>Last Login</label>
                            <div class="value">Today, 10:30 AM</div>
                        </div>
                        <div class="info-item">
                            <label>Account Status</label>
                            <div class="value" style="color: #10b981; font-weight: bold;">● Active</div>
                        </div>
                        <div class="info-item">
                            <label>Two-Factor Auth</label>
                            <div class="value" style="color: #ef4444; font-weight: bold;">● Disabled</div>
                        </div>
                        <div class="info-item">
                            <label>Password Last Changed</label>
                            <div class="value">30 days ago</div>
                        </div>
                    </div>
                </div>

                <div class="profile-card">
                    <h3><i class="fas fa-chart-line"></i> Library Statistics</h3>
                    <div class="stats-grid">
                        <div class="stat-item" onclick="document.getElementById('editProfileModal').style.display='flex'">
                            <div class="stat-number">1,247</div>
                            <div class="stat-label">Books Added</div>
                        </div>
                        <div class="stat-item" onclick="document.getElementById('editProfileModal').style.display='flex'">
                            <div class="stat-number">342</div>
                            <div class="stat-label">Books Edited</div>
                        </div>
                        <div class="stat-item" onclick="document.getElementById('editProfileModal').style.display='flex'">
                            <div class="stat-number">89</div>
                            <div class="stat-label">Books Deleted</div>
                        </div>
                        <div class="stat-item" onclick="document.getElementById('editProfileModal').style.display='flex'">
                            <div class="stat-number">28</div>
                            <div class="stat-label">Users Managed</div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Card -->
                <div class="activity-card">
                    <h3><i class="fas fa-history"></i> Recent Activity</h3>
                    <div class="activity-list">
                        <div class="activity-item" onclick="document.getElementById('editProfileModal').style.display='flex'">
                            <div class="activity-icon">
                                <i class="fas fa-book-medical"></i>
                            </div>
                            <div class="activity-info">
                                <h4>Added New Book</h4>
                                <p>"The Silent Patient" by Alex Michaelides</p>
                            </div>
                            <div class="activity-time">2 hours ago</div>
                        </div>
                        <div class="activity-item" onclick="document.getElementById('editProfileModal').style.display='flex'">
                            <div class="activity-icon">
                                <i class="fas fa-user-edit"></i>
                            </div>
                            <div class="activity-info">
                                <h4>Updated User Profile</h4>
                                <p>Updated permissions for Sarah Johnson</p>
                            </div>
                            <div class="activity-time">5 hours ago</div>
                        </div>
                        <div class="activity-item" onclick="document.getElementById('editProfileModal').style.display='flex'">
                            <div class="activity-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <div class="activity-info">
                                <h4>Generated Monthly Report</h4>
                                <p>Library Usage Report - November 2023</p>
                            </div>
                            <div class="activity-time">Yesterday</div>
                        </div>
                        <div class="activity-item" onclick="document.getElementById('editProfileModal').style.display='flex'">
                            <div class="activity-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="activity-info">
                                <h4>Updated Book Quantity</h4>
                                <p>"Atomic Habits" quantity updated to 15 copies</p>
                            </div>
                            <div class="activity-time">2 days ago</div>
                        </div>
                        <div class="activity-item" onclick="document.getElementById('editProfileModal').style.display='flex'">
                            <div class="activity-icon">
                                <i class="fas fa-cog"></i>
                            </div>
                            <div class="activity-info">
                                <h4>Changed System Settings</h4>
                                <p>Updated loan period from 14 to 21 days</p>
                            </div>
                            <div class="activity-time">3 days ago</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal (Visible for Design Preview) -->
    <div class="modal" id="editProfileModal" style="display: flex;">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-user-edit"></i> Edit Profile</h3>
                <button class="modal-close" onclick="this.parentElement.parentElement.parentElement.style.display='none'">&times;</button>
            </div>
            <form>
                <div class="form-group">
                    <label for="editName">Full Name</label>
                    <input type="text" id="editName" value="John Michael Doe">
                </div>
                <div class="form-group">
                    <label for="editEmail">Email Address</label>
                    <input type="email" id="editEmail" value="john.doe@library.com">
                </div>
                <div class="form-group">
                    <label for="editPhone">Phone Number</label>
                    <input type="tel" id="editPhone" value="+1 (555) 123-4567">
                </div>
                <div class="form-group">
                    <label for="editDepartment">Department</label>
                    <select id="editDepartment">
                        <option value="administration" selected>Library Administration</option>
                        <option value="cataloging">Cataloging</option>
                        <option value="circulation">Circulation</option>
                        <option value="reference">Reference</option>
                        <option value="technical">Technical Services</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editBio">Bio/Description</label>
                    <textarea id="editBio" rows="3">Senior Library Administrator with 5+ years of experience managing library operations and digital resources.</textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="document.getElementById('editProfileModal').style.display='none'">Cancel</button>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {

            // Modal Functions
            function showEditModal() {
                document.getElementById('editProfileModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }

            function closeEditModal() {
                document.getElementById('editProfileModal').style.display = 'none';
                document.body.style.overflow = 'auto';
            }

            // Edit specific field and pre-fill modal
            function editField(fieldName) {
                showEditModal();

                // Pre-fill modal with current values
                setTimeout(() => {
                    const fieldMap = {
                        'full_name': 'editName',
                        'email': 'editEmail',
                        'phone': 'editPhone',
                        'department': 'editDepartment'
                    };

                    const inputId = fieldMap[fieldName];
                    if (inputId) {
                        const input = document.getElementById(inputId);
                        if (input) input.focus();
                    }
                }, 100);
            }

            document.querySelectorAll('.modal').forEach(modal => {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeEditModal();
                    }
                });
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeEditModal();
                }
            });

            document.getElementById('editProfileForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                submitBtn.disabled = true;

                const formData = {
                    action: 'update_profile',
                    full_name: document.getElementById('editName').value,
                    email: document.getElementById('editEmail').value,
                    phone: document.getElementById('editPhone').value,
                    department: document.getElementById('editDepartment').value,
                    bio: document.getElementById('editBio').value
                };

                // Send AJAX request
                $.ajax({
                    url: 'api.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'text',
                    success: function(response) {
                        console.log('Response:', response);

                        const parts = response.split('|');
                        const status = parts[0].split(':')[0];
                        const message = parts[0].split(':')[1];

                        if (status === 'success') {
                            updateProfileUI(formData);

                            showNotification('success', 'Success', message || 'Profile updated successfully');

                            setTimeout(() => {
                                closeEditModal();
                            }, 1500);

                        } else {
                            showNotification('error', 'Error', message || 'Failed to update profile');
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        showNotification('error', 'Error', 'Failed to connect to server');
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }
                });
            });

            function updateProfileUI(data) {
                if (data.full_name) {
                    document.querySelector('.profile-info-header h1').textContent = data.full_name;
                }

                if (data.full_name) {
                    document.querySelector('.info-item:nth-child(1) .value').textContent = data.full_name;
                }
                if (data.email) {
                    document.querySelector('.info-item:nth-child(2) .value').textContent = data.email;
                }
                if (data.phone) {
                    document.querySelector('.info-item:nth-child(3) .value').textContent = data.phone;
                }
                if (data.department) {
                    const departmentSelect = document.getElementById('editDepartment');
                    const departmentText = departmentSelect.options[departmentSelect.selectedIndex].text;
                    document.querySelector('.info-item:nth-child(5) .value').textContent = departmentText;
                }

                const now = new Date();
                const timeString = now.toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit'
                });
                document.querySelector('.info-item:nth-child(6) .value').textContent = 'Just now';

                addActivityLog('Updated profile', 'Profile information was updated', 'just now');
            }

            function addActivityLog(action, description, time) {
                const activityList = document.querySelector('.activity-list');
                const newActivity = document.createElement('div');
                newActivity.className = 'activity-item';
                newActivity.innerHTML = `
            <div class="activity-icon">
                <i class="fas fa-user-edit"></i>
            </div>
            <div class="activity-info">
                <h4>${action}</h4>
                <p>${description}</p>
            </div>
            <div class="activity-time">${time}</div>
        `;

                if (activityList.firstChild) {
                    activityList.insertBefore(newActivity, activityList.firstChild);
                } else {
                    activityList.appendChild(newActivity);
                }

                const activities = activityList.querySelectorAll('.activity-item');
                if (activities.length > 5) {
                    activities[5].remove();
                }
            }

            function showNotification(type, title, message) {
                const existingNotifications = document.querySelectorAll('.notification');
                existingNotifications.forEach(notification => notification.remove());

                const notification = document.createElement('div');
                notification.className = `notification ${type}`;
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: white;
                    padding: 15px 20px;
                    border-radius: 8px;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                    border-left: 4px solid;
                    z-index: 10000;
                    max-width: 350px;
                    animation: slideIn 0.3s ease-out;
                `;

                if (type === 'success') {
                    notification.style.borderLeftColor = '#10b981';
                } else if (type === 'error') {
                    notification.style.borderLeftColor = '#ef4444';
                } else if (type === 'info') {
                    notification.style.borderLeftColor = '#3b82f6';
                }

                let icon = 'fa-info-circle';
                if (type === 'success') icon = 'fa-check-circle';
                if (type === 'error') icon = 'fa-exclamation-circle';

                notification.innerHTML = `
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fas ${icon}" style="font-size: 1.2rem; color: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'}"></i>
                <div>
                    <strong style="display: block; margin-bottom: 3px;">${title}</strong>
                    <p style="margin: 0; color: #666; font-size: 0.9rem;">${message}</p>
                </div>
            </div>
        `;

                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.style.animation = 'slideOut 0.3s ease-out forwards';
                    setTimeout(() => notification.remove(), 300);
                }, 3000);

                if (!document.querySelector('#notification-styles')) {
                    const style = document.createElement('style');
                    style.id = 'notification-styles';
                    style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
                    document.head.appendChild(style);
                }
            }

            document.querySelectorAll('.info-item.editable').forEach(item => {
                item.addEventListener('click', function() {
                    const label = this.querySelector('label').textContent;
                    let fieldName = '';

                    switch (label) {
                        case 'Full Name':
                            fieldName = 'full_name';
                            break;
                        case 'Email Address':
                            fieldName = 'email';
                            break;
                        case 'Phone Number':
                            fieldName = 'phone';
                            break;
                        case 'Department':
                            fieldName = 'department';
                            break;
                    }

                    if (fieldName) {
                        editField(fieldName);
                    }
                });
            });

            document.querySelectorAll('.btn-edit, .avatar-edit-overlay').forEach(btn => {
                btn.addEventListener('click', showEditModal);
            });

            const modalClose = document.querySelector('.modal-close');
            if (modalClose) {
                modalClose.addEventListener('click', closeEditModal);
            }
        });
    </script>
</body>

</html>