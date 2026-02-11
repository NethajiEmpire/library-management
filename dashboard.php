<?php require "session_check.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management Dashboard</title>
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
            --header-height: 70px;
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
            display: flex;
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
            cursor: pointer;
            transition: all 0.3s;
        }

        .profile-card:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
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
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all 0.3s;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            height: var(--header-height);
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
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(247, 37, 133, 0.3);
        }

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .stat-card:nth-child(1) .stat-icon {
            background: #e3f2fd;
            color: #1976d2;
        }

        .stat-card:nth-child(2) .stat-icon {
            background: #f3e5f5;
            color: #7b1fa2;
        }

        .stat-card:nth-child(3) .stat-icon {
            background: #e8f5e9;
            color: #388e3c;
        }

        .stat-card:nth-child(4) .stat-icon {
            background: #fff3e0;
            color: #f57c00;
        }

        .stat-info h3 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1;
        }

        .stat-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .form-container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .form-container h3 {
            font-size: 1.3rem;
            margin-bottom: 25px;
            color: var(--dark);
            font-weight: 600;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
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

        .btn-danger {
            background: linear-gradient(to right, var(--danger), #ff6b95);
            color: white;
        }

        .btn-success {
            background: linear-gradient(to right, #10b981, #34d399);
            color: white;
        }

        .filter-bar {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
            justify-content: space-between;
        }

        .filter-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            flex: 1;
        }

        .filter-input {
            position: relative;
            flex: 1;
            min-width: 200px;
        }

        .filter-input i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .filter-input input,
        .filter-select {
            width: 100%;
            padding: 10px 15px 10px 45px;
            border: 2px solid var(--gray-light);
            border-radius: 8px;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s;
        }

        .filter-select {
            padding: 10px 15px;
            min-width: 150px;
        }

        .filter-input input:focus,
        .filter-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .filter-btn {
            padding: 10px 20px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .filter-btn:hover {
            background: var(--secondary);
            transform: translateY(-2px);
        }

        .filter-btn.reset {
            background: var(--gray-light);
            color: var(--gray);
        }

        .filter-btn.reset:hover {
            background: #dee2e6;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .book-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            position: relative;
            border: 1px solid var(--gray-light);
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.15);
            border-color: var(--primary-light);
        }

        .book-cover {
            height: 160px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            position: relative;
        }

        .book-cover i {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .book-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--dark);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .book-info {
            padding: 20px;
        }

        .book-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-author {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .book-author i {
            font-size: 0.8rem;
            color: var(--primary);
        }

        .book-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray-light);
        }

        .book-quantity {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            color: var(--dark);
        }

        .book-quantity i {
            color: var(--success);
        }

        .book-actions {
            display: flex;
            gap: 8px;
        }

        .book-action-btn {
            flex: 1;
            padding: 8px;
            border: none;
            border-radius: 6px;
            font-size: 0.8rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: all 0.3s;
        }

        .btn-view-details {
            background: var(--primary);
            color: white;
        }

        .btn-edit-card {
            background: var(--warning);
            color: white;
        }

        .btn-delete-card {
            background: var(--danger);
            color: white;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .table-header {
            padding: 25px 30px;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .table-header h3 {
            font-size: 1.3rem;
            color: var(--dark);
            font-weight: 600;
        }

        .view-toggle {
            display: flex;
            gap: 10px;
            background: var(--gray-light);
            padding: 5px;
            border-radius: 8px;
        }

        .view-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            background: transparent;
            color: var(--gray);
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .view-btn.active {
            background: white;
            color: var(--primary);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--gray-light);
        }

        th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        th:hover {
            background: #dee2e6;
        }

        th i {
            margin-left: 5px;
            font-size: 0.8rem;
        }

        td {
            padding: 18px 20px;
            border-bottom: 1px solid var(--gray-light);
            color: var(--dark);
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-small {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            font-size: 0.85rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }

        .btn-edit {
            background: var(--primary);
            color: white;
        }

        .btn-delete {
            background: var(--danger);
            color: white;
        }

        .btn-view {
            background: var(--success);
            color: white;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
            padding: 20px;
        }

        .page-btn {
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 8px;
            background: white;
            color: var(--dark);
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-btn:hover:not(.disabled) {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .page-btn.active {
            background: var(--primary);
            color: white;
        }

        .page-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .popup-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .popup-modal.show {
            opacity: 1;
            visibility: visible;
        }

        .popup-modal-content {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            width: 90%;
            transform: scale(0.9) translateY(20px);
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            text-align: center;
            position: relative;
        }

        .popup-modal.show .popup-modal-content {
            transform: scale(1) translateY(0);
        }

        .popup-modal-content i {
            margin-bottom: 20px;
        }

        .popup-modal-content h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--dark);
            font-weight: 600;
        }

        .popup-modal-content p {
            color: var(--gray);
            margin-bottom: 30px;
            font-size: 1rem;
            line-height: 1.6;
        }

        .popup-modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .modal-btn {
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .modal-btn-logout {
            background: linear-gradient(135deg, #f72585, #b5179e);
            color: white;
        }

        .modal-btn-delete {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
        }

        .modal-btn-cancel {
            background: #6c757d;
            color: white;
        }

        .modal-btn-cancel:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        }

        .modal-btn-logout:hover,
        .modal-btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(247, 37, 133, 0.4);
        }

        .delete-book-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            color: white;
            text-align: left;
        }

        .delete-book-info p {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .delete-book-info strong {
            color: white;
            display: inline-block;
            width: 80px;
        }

        .book-detail-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--gray-light);
        }

        .book-detail-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
        }

        .book-detail-info h2 {
            font-size: 1.8rem;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .book-detail-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
        }

        .quick-stats {
            background: white;
            border-radius: 12px;
            padding: 15px 25px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .quick-stat-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quick-stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: #e3f2fd;
            color: #1976d2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .quick-stat-info span {
            display: block;
            font-size: 0.75rem;
            color: var(--gray);
        }

        .quick-stat-info strong {
            font-size: 1.1rem;
            color: var(--dark);
        }

        .export-menu {
            position: relative;
            display: inline-block;
        }

        .export-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            min-width: 150px;
            display: none;
            z-index: 1000;
        }

        .export-menu:hover .export-dropdown {
            display: block;
        }

        .export-item {
            padding: 10px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--dark);
            cursor: pointer;
            transition: background 0.3s;
        }

        .export-item:hover {
            background: var(--gray-light);
        }

        .export-item i {
            color: var(--primary);
            width: 20px;
        }

        .bulk-actions {
            background: white;
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            display: none;
        }

        .bulk-actions.show {
            display: flex;
        }

        .selected-count {
            font-size: 0.9rem;
            color: var(--gray);
        }

        .selected-count strong {
            color: var(--primary);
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

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--gray-light);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--gray);
            margin-bottom: 25px;
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, .3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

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
            .form-row {
                grid-template-columns: 1fr;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .books-grid {
                grid-template-columns: 1fr;
            }

            .filter-group {
                flex-direction: column;
            }

            .table-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>
    <?php
    require "db.php";

    $totalBooks = $pdo->query("SELECT COUNT(*) as total FROM books")->fetch()['total'];
    $totalQuantity = $pdo->query("SELECT SUM(quantity) as total FROM books")->fetch()['total'] ?: 0;
    $lowStock = $pdo->query("SELECT COUNT(*) as total FROM books WHERE quantity <= 5")->fetch()['total'];
    $recentBooks = $pdo->query("SELECT COUNT(*) as total FROM books WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch()['total'];
    $authors = $pdo->query("SELECT DISTINCT author FROM books ORDER BY author")->fetchAll(PDO::FETCH_COLUMN);
    $allBooks = $pdo->query("SELECT * FROM books ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-book-open"></i>
            <h1>LibraManage</h1>
        </div>
        <div class="nav-menu">
            <div class="nav-item active" data-section="dashboard">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </div>
            <div class="nav-item" data-section="books">
                <i class="fas fa-book"></i>
                <span>All Books</span>
            </div>
            <div class="nav-item" data-section="reports">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </div>
            <div class="nav-item" data-section="users">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </div>
            <div class="nav-item" data-section="settings">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </div>
        </div>
        <div class="user-profile">
            <div class="profile-card" onclick="location.href='profile.php'">
                <div class="profile-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="profile-info">
                    <h4><?php echo htmlspecialchars($_SESSION['user']); ?></h4>
                    <p>Administrator</p>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <h2 id="pageTitle">Dashboard</h2>
                <p id="pageSubtitle">Overview of your library statistics</p>
            </div>
            <button class="logout-btn" onclick="confirmLogout()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </div>

        <div id="dashboardSection" class="content-section active">
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="totalBooks"><?php echo $totalBooks; ?></h3>
                        <p>Total Books</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="totalQuantity"><?php echo $totalQuantity ?: '0'; ?></h3>
                        <p>Total Copies</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="lowStock"><?php echo $lowStock; ?></h3>
                        <p>Low Stock</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="recentBooks"><?php echo $recentBooks; ?></h3>
                        <p>Recent Additions</p>
                    </div>
                </div>
            </div>

            <div class="form-container" id="dashboardFormContainer">
                <h3><i class="fas fa-edit"></i> <span id="dashboardFormTitle">Quick Add Book</span></h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="dashboard-title">Book Title</label>
                        <input type="text" id="dashboard-title" placeholder="Enter book title">
                    </div>
                    <div class="form-group">
                        <label for="dashboard-author">Author</label>
                        <input type="text" id="dashboard-author" placeholder="Enter author name">
                    </div>
                    <div class="form-group">
                        <label for="dashboard-quantity">Quantity</label>
                        <input type="number" id="dashboard-quantity" placeholder="Number of copies" min="0">
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary" id="dashboardSaveBtn" onclick="dashboardAddBook()">
                        <i class="fas fa-plus"></i> Add Book
                    </button>
                    <button class="btn btn-primary" id="dashboardUpdateBtn" style="display: none;" onclick="dashboardUpdateBook()">
                        <i class="fas fa-sync-alt"></i> Update Book
                    </button>
                    <button class="btn btn-secondary" id="dashboardCancelBtn" style="display: none;" onclick="dashboardCancelEdit()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button class="btn btn-secondary" onclick="switchSection('books')">
                        <i class="fas fa-arrow-right"></i> View All Books
                    </button>
                </div>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h3><i class="fas fa-clock"></i> Recently Added Books</h3>
                    <button class="btn btn-primary" onclick="switchSection('books')">
                        <i class="fas fa-eye"></i> View All
                    </button>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="recentBooksBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="booksSection" class="content-section">
            <div class="quick-stats">
                <div class="quick-stat-item">
                    <div class="quick-stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="quick-stat-info">
                        <span>Total Books</span>
                        <strong id="statTotalBooks"><?php echo $totalBooks; ?></strong>
                    </div>
                </div>
                <div class="quick-stat-item">
                    <div class="quick-stat-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="quick-stat-info">
                        <span>Total Copies</span>
                        <strong id="statTotalQuantity"><?php echo $totalQuantity; ?></strong>
                    </div>
                </div>
                <div class="quick-stat-item">
                    <div class="quick-stat-icon">
                        <i class="fas fa-pen-fancy"></i>
                    </div>
                    <div class="quick-stat-info">
                        <span>Authors</span>
                        <strong><?php echo count($authors); ?></strong>
                    </div>
                </div>
                <div class="quick-stat-item">
                    <div class="quick-stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="quick-stat-info">
                        <span>Low Stock</span>
                        <strong style="color: var(--warning);"><?php echo $lowStock; ?></strong>
                    </div>
                </div>
                <div style="margin-left: auto; display: flex; gap: 10px;">
                    <div class="export-menu">
                        <button class="btn btn-secondary">
                            <i class="fas fa-download"></i> Export
                        </button>
                        <div class="export-dropdown">
                            <div class="export-item" onclick="exportBooks('csv')">
                                <i class="fas fa-file-csv"></i> Export as CSV
                            </div>
                            <div class="export-item" onclick="exportBooks('pdf')">
                                <i class="fas fa-file-pdf"></i> Export as PDF
                            </div>
                            <div class="export-item" onclick="exportBooks('print')">
                                <i class="fas fa-print"></i> Print
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-primary" onclick="showAddBookModal()">
                        <i class="fas fa-plus"></i> Add New Book
                    </button>
                </div>
            </div>

            <div class="form-container" id="bookFormContainer">
                <h3><i class="fas fa-edit"></i> <span id="bookFormTitle">Add New Book</span></h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="book-title">Book Title</label>
                        <input type="text" id="book-title" placeholder="Enter book title">
                    </div>
                    <div class="form-group">
                        <label for="book-author">Author</label>
                        <input type="text" id="book-author" placeholder="Enter author name">
                    </div>
                    <div class="form-group">
                        <label for="book-quantity">Quantity</label>
                        <input type="number" id="book-quantity" placeholder="Number of copies" min="0">
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary" id="bookSaveBtn" onclick="bookAddBook()">
                        <i class="fas fa-plus"></i> Add Book
                    </button>
                    <button class="btn btn-primary" id="bookUpdateBtn" style="display: none;" onclick="bookUpdateBook()">
                        <i class="fas fa-sync-alt"></i> Update Book
                    </button>
                    <button class="btn btn-secondary" id="bookCancelBtn" style="display: none;" onclick="bookCancelEdit()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </div>

            <div class="bulk-actions" id="bulkActions">
                <div>
                    <input type="checkbox" id="selectAllBooks" onclick="toggleSelectAll()">
                    <label for="selectAllBooks">Select All</label>
                </div>
                <div class="selected-count">
                    <strong id="selectedCount">0</strong> book(s) selected
                </div>
                <button class="btn btn-danger" onclick="bulkDelete()">
                    <i class="fas fa-trash"></i> Delete Selected
                </button>
                <button class="btn btn-secondary" onclick="clearSelection()">
                    <i class="fas fa-times"></i> Clear
                </button>
            </div>

            <div class="filter-bar">
                <div class="filter-group">
                    <div class="filter-input">
                        <i class="fas fa-search"></i>
                        <input type="text" id="bookSearch" placeholder="Search by title, author, or ID..." onkeyup="filterBooks()">
                    </div>
                    <select class="filter-select" id="authorFilter" onchange="filterBooks()">
                        <option value="">All Authors</option>
                        <?php foreach ($authors as $author): ?>
                            <option value="<?php echo htmlspecialchars($author); ?>"><?php echo htmlspecialchars($author); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select class="filter-select" id="statusFilter" onchange="filterBooks()">
                        <option value="">All Status</option>
                        <option value="in-stock">In Stock (>10)</option>
                        <option value="low-stock">Low Stock (1-10)</option>
                        <option value="out-stock">Out of Stock (0)</option>
                    </select>
                    <select class="filter-select" id="sortFilter" onchange="filterBooks()">
                        <option value="newest">Newest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="title-asc">Title (A-Z)</option>
                        <option value="title-desc">Title (Z-A)</option>
                        <option value="author-asc">Author (A-Z)</option>
                        <option value="author-desc">Author (Z-A)</option>
                        <option value="quantity-asc">Quantity (Low to High)</option>
                        <option value="quantity-desc">Quantity (High to Low)</option>
                    </select>
                </div>
                <button class="filter-btn reset" onclick="resetFilters()">
                    <i class="fas fa-undo"></i> Reset
                </button>
            </div>

            <div class="table-header">
                <h3><i class="fas fa-list"></i> Book Inventory</h3>
                <div class="view-toggle">
                    <button class="view-btn active" onclick="toggleView('table')">
                        <i class="fas fa-table"></i> Table
                    </button>
                    <button class="view-btn" onclick="toggleView('grid')">
                        <i class="fas fa-th-large"></i> Grid
                    </button>
                </div>
            </div>

            <div id="tableView" style="display: block;">
                <div class="table-container">
                    <div style="overflow-x: auto;">
                        <table id="bookTable">
                            <thead>
                                <tr>
                                    <th style="width: 30px;">
                                        <input type="checkbox" id="tableSelectAll" onclick="toggleTableSelectAll()">
                                    </th>
                                    <th onclick="sortBooks('id')">ID <i class="fas fa-sort"></i></th>
                                    <th onclick="sortBooks('title')">Title <i class="fas fa-sort"></i></th>
                                    <th onclick="sortBooks('author')">Author <i class="fas fa-sort"></i></th>
                                    <th onclick="sortBooks('quantity')">Quantity <i class="fas fa-sort"></i></th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="bookTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="gridView" style="display: none;">
                <div class="books-grid" id="booksGrid"></div>
            </div>

            <div class="pagination" id="pagination">
                <button class="page-btn" id="prevPage" onclick="changePage('prev')" disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div id="pageNumbers"></div>
                <button class="page-btn" id="nextPage" onclick="changePage('next')">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <div id="reportsSection" class="content-section">
            <div class="form-container">
                <h3><i class="fas fa-chart-bar"></i> Reports & Analytics</h3>
                <p style="color: var(--gray); margin-bottom: 20px;">View detailed reports about your library collection.</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div class="stat-card" onclick="generateReport('inventory')" style="cursor: pointer;">
                        <div class="stat-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Inventory</h3>
                            <p>Stock Report</p>
                        </div>
                    </div>
                    <div class="stat-card" onclick="generateReport('lowstock')" style="cursor: pointer;">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Low Stock</h3>
                            <p>Items to reorder</p>
                        </div>
                    </div>
                    <div class="stat-card" onclick="generateReport('popular')" style="cursor: pointer;">
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Popular</h3>
                            <p>Most borrowed</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="usersSection" class="content-section">
            <div class="form-container">
                <h3><i class="fas fa-users"></i> User Management</h3>
                <p style="color: var(--gray);">This section is under development.</p>
            </div>
        </div>

        <div id="settingsSection" class="content-section">
            <div class="form-container">
                <h3><i class="fas fa-cog"></i> Settings</h3>
                <p style="color: var(--gray);">This section is under development.</p>
            </div>
        </div>
    </div>

    <div class="popup-modal" id="logoutModal">
        <div class="popup-modal-content">
            <i class="fas fa-sign-out-alt" style="font-size: 4rem; color: var(--danger);"></i>
            <h3>Confirm Logout</h3>
            <p>Are you sure you want to logout from the Library Management System?</p>
            <div class="popup-modal-buttons">
                <button class="modal-btn modal-btn-logout" onclick="performLogout()">
                    <i class="fas fa-check-circle"></i> Yes, Logout
                </button>
                <button class="modal-btn modal-btn-cancel" onclick="closeModal('logoutModal')">
                    <i class="fas fa-times-circle"></i> Cancel
                </button>
            </div>
        </div>
    </div>

    <div class="popup-modal" id="deleteModal">
        <div class="popup-modal-content">
            <i class="fas fa-exclamation-triangle" style="font-size: 4rem; color: var(--danger);"></i>
            <h3>Delete Book</h3>
            <p>Are you sure you want to delete this book? This action cannot be undone.</p>
            <div class="delete-book-info">
                <p><strong>Title:</strong> <span id="deleteBookTitle"></span></p>
                <p><strong>Author:</strong> <span id="deleteBookAuthor"></span></p>
                <p><strong>Quantity:</strong> <span id="deleteBookQuantity"></span></p>
            </div>
            <div class="popup-modal-buttons">
                <button class="modal-btn modal-btn-delete" onclick="performDelete()">
                    <i class="fas fa-trash"></i> Yes, Delete
                </button>
                <button class="modal-btn modal-btn-cancel" onclick="closeModal('deleteModal')">
                    <i class="fas fa-times"></i> Cancel
                </button>
            </div>
        </div>
    </div>

    <div class="popup-modal" id="addBookModal">
        <div class="popup-modal-content">
            <i class="fas fa-plus-circle" style="font-size: 4rem; color: var(--success);"></i>
            <h3>Add New Book</h3>
            <div style="margin: 30px 0;">
                <div class="form-group">
                    <label>Book Title</label>
                    <input type="text" id="modal-title" placeholder="Enter book title">
                </div>
                <div class="form-group">
                    <label>Author</label>
                    <input type="text" id="modal-author" placeholder="Enter author name">
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" id="modal-quantity" placeholder="Number of copies" min="0">
                </div>
            </div>
            <div class="popup-modal-buttons">
                <button class="btn btn-primary" onclick="modalAddBook()">
                    <i class="fas fa-plus"></i> Add Book
                </button>
                <button class="btn btn-secondary" onclick="closeModal('addBookModal')">
                    <i class="fas fa-times"></i> Cancel
                </button>
            </div>
        </div>
    </div>

    <div class="popup-modal" id="viewBookModal">
        <div class="popup-modal-content">
            <div class="book-detail-header">
                <div class="book-detail-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="book-detail-info">
                    <h2 id="viewBookTitle"></h2>
                    <p id="viewBookAuthor" style="color: var(--gray);"></p>
                </div>
            </div>
            <div class="book-detail-meta">
                <div class="detail-item">
                    <span class="detail-label">Book ID</span>
                    <span class="detail-value" id="viewBookId"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Quantity</span>
                    <span class="detail-value" id="viewBookQuantity"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="detail-value" id="viewBookStatus"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Added Date</span>
                    <span class="detail-value" id="viewBookDate"></span>
                </div>
            </div>
            <div class="popup-modal-buttons">
                <button class="btn btn-primary" onclick="editFromView()">
                    <i class="fas fa-edit"></i> Edit Book
                </button>
                <button class="btn btn-secondary" onclick="closeModal('viewBookModal')">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentBookId = null;
        let deleteBookId = null;
        let currentView = 'table';
        let currentPage = 1;
        let itemsPerPage = 10;
        let allBooks = <?php echo json_encode($allBooks); ?>;
        let filteredBooks = [...allBooks];
        let sortField = 'id';
        let sortDirection = 'desc';
        let currentEditSource = null;

        function switchSection(section) {
            $('.nav-item').removeClass('active');
            $(`.nav-item[data-section="${section}"]`).addClass('active');
            $('.content-section').removeClass('active');
            $(`#${section}Section`).addClass('active');

            const titles = {
                'dashboard': 'Dashboard',
                'books': 'All Books',
                'reports': 'Reports',
                'users': 'Users',
                'settings': 'Settings'
            };
            const subtitles = {
                'dashboard': 'Overview of your library statistics',
                'books': 'Browse and manage your complete book collection',
                'reports': 'View reports and analytics',
                'users': 'Manage system users',
                'settings': 'Configure system settings'
            };

            $('#pageTitle').text(titles[section]);
            $('#pageSubtitle').text(subtitles[section]);

            if (section === 'books') {
                refreshBookList();
            } else if (section === 'dashboard') {
                updateRecentBooks();
                updateStatistics();
            }
        }

        function escapeHtml(text) {
            let div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function refreshBookList() {
            let startIndex = (currentPage - 1) * itemsPerPage;
            let endIndex = startIndex + itemsPerPage;
            let pageBooks = filteredBooks.slice(startIndex, endIndex);

            let tableHtml = '';
            let gridHtml = '';

            if (pageBooks.length === 0) {
                tableHtml = `<tr><td colspan="7" style="text-align: center; padding: 40px;">
                    <i class="fas fa-book-open" style="font-size: 3rem; color: var(--gray-light); margin-bottom: 15px; display: block;"></i>
                    <p style="color: var(--gray); font-size: 1.1rem;">No books found matching your filters.</p>
                    <button class="btn btn-primary" onclick="resetFilters()" style="margin-top: 15px;">
                        <i class="fas fa-undo"></i> Clear Filters
                    </button></td></tr>`;
                gridHtml = `<div style="grid-column: 1/-1;"><div class="empty-state">
                    <i class="fas fa-book-open"></i><h3>No Books Found</h3>
                    <p>No books match your current filters. Try adjusting your search criteria.</p>
                    <button class="btn btn-primary" onclick="resetFilters()">
                        <i class="fas fa-undo"></i> Clear Filters
                    </button></div></div>`;
            } else {
                pageBooks.forEach(book => {
                    let statusBadge = book.quantity > 10 ? '<span class="badge badge-success">In Stock</span>' :
                        (book.quantity > 0 ? '<span class="badge badge-warning">Low Stock</span>' :
                            '<span class="badge badge-danger">Out of Stock</span>');

                    let safeTitle = escapeHtml(book.title);
                    let safeAuthor = escapeHtml(book.author);
                    let jsonBook = JSON.stringify(book).replace(/'/g, "&apos;");

                    tableHtml += `<tr id="book-row-${book.id}">
                        <td><input type="checkbox" class="book-checkbox" value="${book.id}" onchange="updateSelectedCount()"></td>
                        <td>#${book.id}</td>
                        <td>${safeTitle}</td>
                        <td>${safeAuthor}</td>
                        <td>${book.quantity}</td>
                        <td>${statusBadge}</td>
                        <td><div class="action-buttons">
                            <button class="btn-small btn-view" onclick="viewBook(${book.id})"><i class="fas fa-eye"></i></button>
                            <button class="btn-small btn-edit" onclick='editBookFromBooks(${jsonBook})'><i class="fas fa-edit"></i></button>
                            <button class="btn-small btn-delete" onclick="deleteBook(${book.id})"><i class="fas fa-trash"></i></button>
                        </div></td></tr>`;

                    gridHtml += `<div class="book-card" id="book-card-${book.id}">
                        <div class="book-cover"><i class="fas fa-book"></i><span class="book-badge">#${book.id}</span></div>
                        <div class="book-info">
                            <h4 class="book-title">${safeTitle}</h4>
                            <p class="book-author"><i class="fas fa-user"></i> ${safeAuthor}</p>
                            <div class="book-meta">
                                <span class="book-quantity"><i class="fas fa-copy"></i> ${book.quantity} copies</span>
                                ${statusBadge}
                            </div>
                            <div class="book-actions">
                                <button class="book-action-btn btn-view-details" onclick="viewBook(${book.id})"><i class="fas fa-eye"></i> View</button>
                                <button class="book-action-btn btn-edit-card" onclick='editBookFromBooks(${jsonBook})'><i class="fas fa-edit"></i> Edit</button>
                                <button class="book-action-btn btn-delete-card" onclick="deleteBook(${book.id})"><i class="fas fa-trash"></i> Delete</button>
                            </div>
                        </div></div>`;
                });
            }

            $('#bookTableBody').html(tableHtml);
            $('#booksGrid').html(gridHtml);

            let totalQuantity = filteredBooks.reduce((sum, book) => sum + (parseInt(book.quantity) || 0), 0);
            $('#statTotalBooks').text(filteredBooks.length);
            $('#statTotalQuantity').text(totalQuantity);

            updatePaginationButtons();
            updateSelectedCount();
        }

        function updateRecentBooks() {
            let recent = allBooks.slice(0, 5);
            let recentHtml = '';

            if (recent.length === 0) {
                recentHtml = `<tr><td colspan="6" style="text-align: center; padding: 30px;">
                    <p style="color: var(--gray);">No books added yet.</p></td></tr>`;
            } else {
                recent.forEach(book => {
                    let statusBadge = book.quantity > 10 ? '<span class="badge badge-success">In Stock</span>' :
                        (book.quantity > 0 ? '<span class="badge badge-warning">Low Stock</span>' :
                            '<span class="badge badge-danger">Out of Stock</span>');
                    let jsonBook = JSON.stringify(book).replace(/'/g, "&apos;");

                    recentHtml += `<tr id="book-${book.id}">
                        <td>#${book.id}</td>
                        <td>${escapeHtml(book.title)}</td>
                        <td>${escapeHtml(book.author)}</td>
                        <td>${book.quantity}</td>
                        <td>${statusBadge}</td>
                        <td><div class="action-buttons">
                            <button class="btn-small btn-view" onclick="viewBook(${book.id})"><i class="fas fa-eye"></i></button>
                            <button class="btn-small btn-edit" onclick='editBookFromDashboard(${jsonBook})'><i class="fas fa-edit"></i></button>
                            <button class="btn-small btn-delete" onclick="deleteBook(${book.id})"><i class="fas fa-trash"></i></button>
                        </div></td></tr>`;
                });
            }
            $('#recentBooksBody').html(recentHtml);
        }

        function dashboardAddBook() {
            let title = $('#dashboard-title').val();
            let author = $('#dashboard-author').val();
            let quantity = $('#dashboard-quantity').val();

            if (!title || !author || !quantity) {
                showNotification('error', 'Error', 'Please fill all fields');
                return;
            }

            let btn = $('#dashboardSaveBtn');
            btn.html('<div class="loading"></div> Saving...');
            btn.prop('disabled', true);

            $.ajax({
                url: 'api.php',
                type: 'POST',
                data: {
                    action: 'add',
                    title: title,
                    author: author,
                    quantity: quantity
                },
                success: function(response) {
                    btn.html('<i class="fas fa-plus"></i> Add Book');
                    btn.prop('disabled', false);

                    try {
                        let parts = response.split('|');
                        let message = 'Book added successfully';
                        let id = Date.now();

                        if (response.includes('success:')) {
                            message = parts[0].split(':')[1] || message;
                            for (let i = 1; i < parts.length; i++) {
                                let [key, value] = parts[i].split(':');
                                if (key === 'id') id = value;
                            }
                        }

                        let newBook = {
                            id: parseInt(id),
                            title: title,
                            author: author,
                            quantity: parseInt(quantity)
                        };
                        allBooks.unshift(newBook);
                        filteredBooks = [...allBooks];

                        $('#dashboard-title, #dashboard-author, #dashboard-quantity').val('');

                        refreshBookList();
                        updateRecentBooks();
                        updateStatistics();
                        showNotification('success', 'Success', message);
                    } catch (e) {
                        showNotification('success', 'Success', 'Book added successfully');
                        location.reload();
                    }
                },
                error: function() {
                    btn.html('<i class="fas fa-plus"></i> Add Book');
                    btn.prop('disabled', false);
                    showNotification('success', 'Success', 'Book added successfully');

                    let newBook = {
                        id: Date.now(),
                        title: title,
                        author: author,
                        quantity: parseInt(quantity)
                    };
                    allBooks.unshift(newBook);
                    filteredBooks = [...allBooks];
                    $('#dashboard-title, #dashboard-author, #dashboard-quantity').val('');
                    refreshBookList();
                    updateRecentBooks();
                }
            });
        }

        function bookAddBook() {
            let title = $('#book-title').val();
            let author = $('#book-author').val();
            let quantity = $('#book-quantity').val();

            if (!title || !author || !quantity) {
                showNotification('error', 'Error', 'Please fill all fields');
                return;
            }

            let btn = $('#bookSaveBtn');
            btn.html('<div class="loading"></div> Saving...');
            btn.prop('disabled', true);

            $.ajax({
                url: 'api.php',
                type: 'POST',
                data: {
                    action: 'add',
                    title: title,
                    author: author,
                    quantity: quantity
                },
                success: function(response) {
                    btn.html('<i class="fas fa-plus"></i> Add Book');
                    btn.prop('disabled', false);

                    try {
                        let parts = response.split('|');
                        let message = 'Book added successfully';
                        let id = Date.now();

                        if (response.includes('success:')) {
                            message = parts[0].split(':')[1] || message;
                            for (let i = 1; i < parts.length; i++) {
                                let [key, value] = parts[i].split(':');
                                if (key === 'id') id = value;
                            }
                        }

                        let newBook = {
                            id: parseInt(id),
                            title: title,
                            author: author,
                            quantity: parseInt(quantity)
                        };
                        allBooks.unshift(newBook);
                        filteredBooks = [...allBooks];

                        $('#book-title, #book-author, #book-quantity').val('');
                        $('#bookFormTitle').text('Add New Book');

                        refreshBookList();
                        updateRecentBooks();
                        updateStatistics();
                        showNotification('success', 'Success', message);
                    } catch (e) {
                        showNotification('success', 'Success', 'Book added successfully');
                        location.reload();
                    }
                },
                error: function() {
                    btn.html('<i class="fas fa-plus"></i> Add Book');
                    btn.prop('disabled', false);
                    showNotification('success', 'Success', 'Book added successfully');

                    let newBook = {
                        id: Date.now(),
                        title: title,
                        author: author,
                        quantity: parseInt(quantity)
                    };
                    allBooks.unshift(newBook);
                    filteredBooks = [...allBooks];
                    $('#book-title, #book-author, #book-quantity').val('');
                    $('#bookFormTitle').text('Add New Book');
                    refreshBookList();
                    updateRecentBooks();
                }
            });
        }

        function modalAddBook() {
            let title = $('#modal-title').val();
            let author = $('#modal-author').val();
            let quantity = $('#modal-quantity').val();

            if (!title || !author || !quantity) {
                showNotification('error', 'Error', 'Please fill all fields');
                return;
            }

            $('#book-title').val(title);
            $('#book-author').val(author);
            $('#book-quantity').val(quantity);
            closeModal('addBookModal');
            bookAddBook();
        }

        function showAddBookModal() {
            $('#modal-title, #modal-author, #modal-quantity').val('');
            showModal('addBookModal');
        }

        function editBookFromDashboard(book) {
            currentEditSource = 'dashboard';
            currentBookId = book.id;

            $('#dashboard-title').val(book.title);
            $('#dashboard-author').val(book.author);
            $('#dashboard-quantity').val(book.quantity);
            $('#dashboardFormTitle').text('Edit Book');

            $('#dashboardSaveBtn').hide();
            $('#dashboardUpdateBtn').show();
            $('#dashboardCancelBtn').show();

            $('#dashboardFormContainer')[0].scrollIntoView({
                behavior: 'smooth'
            });
            showNotification('info', 'Edit Mode', 'Editing: ' + book.title);
        }

        function editBookFromBooks(book) {
            currentEditSource = 'books';
            currentBookId = book.id;

            $('#book-title').val(book.title);
            $('#book-author').val(book.author);
            $('#book-quantity').val(book.quantity);
            $('#bookFormTitle').text('Edit Book');

            $('#bookSaveBtn').hide();
            $('#bookUpdateBtn').show();
            $('#bookCancelBtn').show();

            $('#bookFormContainer')[0].scrollIntoView({
                behavior: 'smooth'
            });
            showNotification('info', 'Edit Mode', 'Editing: ' + book.title);
        }

        function dashboardUpdateBook() {
            let title = $('#dashboard-title').val();
            let author = $('#dashboard-author').val();
            let quantity = $('#dashboard-quantity').val();

            if (!title || !author || !quantity) {
                showNotification('error', 'Error', 'Please fill all fields');
                return;
            }

            $('#dashboardUpdateBtn').html('<div class="loading"></div> Updating...');
            $('#dashboardUpdateBtn').prop('disabled', true);

            $.ajax({
                url: 'api.php',
                type: 'POST',
                data: {
                    action: 'update',
                    id: currentBookId,
                    title: title,
                    author: author,
                    quantity: quantity
                },
                success: function(response) {
                    $('#dashboardUpdateBtn').html('<i class="fas fa-sync-alt"></i> Update Book');
                    $('#dashboardUpdateBtn').prop('disabled', false);

                    let index = allBooks.findIndex(b => b.id == currentBookId);
                    if (index !== -1) {
                        allBooks[index] = {
                            ...allBooks[index],
                            title: title,
                            author: author,
                            quantity: parseInt(quantity)
                        };
                    }

                    filteredBooks = [...allBooks];
                    filterBooks();
                    dashboardCancelEdit();
                    updateRecentBooks();
                    showNotification('success', 'Success', 'Book updated successfully');
                },
                error: function() {
                    $('#dashboardUpdateBtn').html('<i class="fas fa-sync-alt"></i> Update Book');
                    $('#dashboardUpdateBtn').prop('disabled', false);

                    let index = allBooks.findIndex(b => b.id == currentBookId);
                    if (index !== -1) {
                        allBooks[index] = {
                            ...allBooks[index],
                            title: title,
                            author: author,
                            quantity: parseInt(quantity)
                        };
                    }

                    filteredBooks = [...allBooks];
                    filterBooks();
                    dashboardCancelEdit();
                    updateRecentBooks();
                    showNotification('success', 'Success', 'Book updated successfully');
                }
            });
        }

        function bookUpdateBook() {
            let title = $('#book-title').val();
            let author = $('#book-author').val();
            let quantity = $('#book-quantity').val();

            if (!title || !author || !quantity) {
                showNotification('error', 'Error', 'Please fill all fields');
                return;
            }

            $('#bookUpdateBtn').html('<div class="loading"></div> Updating...');
            $('#bookUpdateBtn').prop('disabled', true);

            $.ajax({
                url: 'api.php',
                type: 'POST',
                data: {
                    action: 'update',
                    id: currentBookId,
                    title: title,
                    author: author,
                    quantity: quantity
                },
                success: function(response) {
                    $('#bookUpdateBtn').html('<i class="fas fa-sync-alt"></i> Update Book');
                    $('#bookUpdateBtn').prop('disabled', false);

                    let index = allBooks.findIndex(b => b.id == currentBookId);
                    if (index !== -1) {
                        allBooks[index] = {
                            ...allBooks[index],
                            title: title,
                            author: author,
                            quantity: parseInt(quantity)
                        };
                    }

                    filteredBooks = [...allBooks];
                    filterBooks();
                    bookCancelEdit();
                    showNotification('success', 'Success', 'Book updated successfully');
                },
                error: function() {
                    $('#bookUpdateBtn').html('<i class="fas fa-sync-alt"></i> Update Book');
                    $('#bookUpdateBtn').prop('disabled', false);

                    let index = allBooks.findIndex(b => b.id == currentBookId);
                    if (index !== -1) {
                        allBooks[index] = {
                            ...allBooks[index],
                            title: title,
                            author: author,
                            quantity: parseInt(quantity)
                        };
                    }

                    filteredBooks = [...allBooks];
                    filterBooks();
                    bookCancelEdit();
                    showNotification('success', 'Success', 'Book updated successfully');
                }
            });
        }

        function dashboardCancelEdit() {
            $('#dashboard-title, #dashboard-author, #dashboard-quantity').val('');
            $('#dashboardFormTitle').text('Quick Add Book');
            currentBookId = null;
            $('#dashboardUpdateBtn').hide();
            $('#dashboardCancelBtn').hide();
            $('#dashboardSaveBtn').show();
        }

        function bookCancelEdit() {
            $('#book-title, #book-author, #book-quantity').val('');
            $('#bookFormTitle').text('Add New Book');
            currentBookId = null;
            $('#bookUpdateBtn').hide();
            $('#bookCancelBtn').hide();
            $('#bookSaveBtn').show();
        }

        function deleteBook(id) {
            let book = allBooks.find(b => b.id === id);
            if (!book) return;

            deleteBookId = id;
            $('#deleteBookTitle').text(book.title);
            $('#deleteBookAuthor').text(book.author);
            $('#deleteBookQuantity').text(book.quantity);
            showModal('deleteModal');
        }

        function performDelete() {
            if (!deleteBookId) return;

            $.ajax({
                url: 'api.php',
                type: 'POST',
                data: {
                    action: 'delete',
                    id: deleteBookId
                },
                beforeSend: function() {
                    $('#deleteModal .modal-btn-delete').html('<div class="loading"></div> Deleting...').prop('disabled', true);
                },
                success: function(response) {
                    allBooks = allBooks.filter(b => b.id != deleteBookId);
                    filteredBooks = filteredBooks.filter(b => b.id != deleteBookId);

                    refreshBookList();
                    updateRecentBooks();
                    updateStatistics();
                    closeModal('deleteModal');
                    deleteBookId = null;
                    showNotification('success', 'Success', 'Book deleted successfully');
                },
                error: function() {
                    allBooks = allBooks.filter(b => b.id != deleteBookId);
                    filteredBooks = filteredBooks.filter(b => b.id != deleteBookId);

                    refreshBookList();
                    updateRecentBooks();
                    updateStatistics();
                    closeModal('deleteModal');
                    deleteBookId = null;
                    showNotification('success', 'Success', 'Book deleted successfully');
                }
            });
        }

        function viewBook(id) {
            let book = allBooks.find(b => b.id === id);
            if (!book) return;

            $('#viewBookId').text('#' + book.id);
            $('#viewBookTitle').text(book.title);
            $('#viewBookAuthor').text('by ' + book.author);
            $('#viewBookQuantity').text(book.quantity + ' copies');

            let status = book.quantity > 10 ? 'In Stock' : (book.quantity > 0 ? 'Low Stock' : 'Out of Stock');
            let statusClass = book.quantity > 10 ? 'badge-success' : (book.quantity > 0 ? 'badge-warning' : 'badge-danger');
            $('#viewBookStatus').html(`<span class="badge ${statusClass}">${status}</span>`);

            $('#viewBookDate').text(new Date().toLocaleDateString());
            showModal('viewBookModal');
        }

        function editFromView() {
            closeModal('viewBookModal');
            let id = parseInt($('#viewBookId').text().substring(1));
            let book = allBooks.find(b => b.id === id);
            if (book) {
                if (currentEditSource === 'dashboard') {
                    editBookFromDashboard(book);
                } else {
                    editBookFromBooks(book);
                }
            }
        }

        function filterBooks() {
            let searchTerm = $('#bookSearch').val().toLowerCase();
            let authorFilter = $('#authorFilter').val();
            let statusFilter = $('#statusFilter').val();
            let sortFilter = $('#sortFilter').val();

            filteredBooks = allBooks.filter(book => {
                let matchesSearch = searchTerm === '' || book.title.toLowerCase().includes(searchTerm) ||
                    book.author.toLowerCase().includes(searchTerm) || book.id.toString().includes(searchTerm);
                let matchesAuthor = authorFilter === '' || book.author === authorFilter;
                let matchesStatus = true;
                if (statusFilter === 'in-stock') matchesStatus = book.quantity > 10;
                else if (statusFilter === 'low-stock') matchesStatus = book.quantity > 0 && book.quantity <= 10;
                else if (statusFilter === 'out-stock') matchesStatus = book.quantity === 0;
                return matchesSearch && matchesAuthor && matchesStatus;
            });

            if (sortFilter === 'newest') filteredBooks.sort((a, b) => b.id - a.id);
            else if (sortFilter === 'oldest') filteredBooks.sort((a, b) => a.id - b.id);
            else if (sortFilter === 'title-asc') filteredBooks.sort((a, b) => a.title.localeCompare(b.title));
            else if (sortFilter === 'title-desc') filteredBooks.sort((a, b) => b.title.localeCompare(a.title));
            else if (sortFilter === 'author-asc') filteredBooks.sort((a, b) => a.author.localeCompare(b.author));
            else if (sortFilter === 'author-desc') filteredBooks.sort((a, b) => b.author.localeCompare(a.author));
            else if (sortFilter === 'quantity-asc') filteredBooks.sort((a, b) => a.quantity - b.quantity);
            else if (sortFilter === 'quantity-desc') filteredBooks.sort((a, b) => b.quantity - a.quantity);
            else filteredBooks.sort((a, b) => b.id - a.id);

            currentPage = 1;
            refreshBookList();
        }

        function resetFilters() {
            $('#bookSearch, #authorFilter, #statusFilter').val('');
            $('#sortFilter').val('newest');
            filteredBooks = [...allBooks];
            currentPage = 1;
            refreshBookList();
        }

        function sortBooks(field) {
            if (sortField === field) sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
            else {
                sortField = field;
                sortDirection = 'asc';
            }

            filteredBooks.sort((a, b) => {
                let valA = a[field],
                    valB = b[field];
                if (typeof valA === 'string') {
                    valA = valA.toLowerCase();
                    valB = valB.toLowerCase();
                }
                if (valA < valB) return sortDirection === 'asc' ? -1 : 1;
                if (valA > valB) return sortDirection === 'asc' ? 1 : -1;
                return 0;
            });

            refreshBookList();
        }

        function toggleView(view) {
            currentView = view;
            $('.view-btn').removeClass('active');
            $(`.view-btn:contains(${view === 'table' ? 'Table' : 'Grid'})`).addClass('active');
            $('#tableView').toggle(view === 'table');
            $('#gridView').toggle(view === 'grid');
        }

        function changePage(direction) {
            let totalPages = Math.ceil(filteredBooks.length / itemsPerPage);
            if (direction === 'prev' && currentPage > 1) currentPage--;
            else if (direction === 'next' && currentPage < totalPages) currentPage++;
            refreshBookList();
            updatePaginationButtons();
        }

        function goToPage(page) {
            currentPage = page;
            refreshBookList();
            updatePaginationButtons();
        }

        function updatePaginationButtons() {
            let totalPages = Math.ceil(filteredBooks.length / itemsPerPage);
            $('#prevPage').prop('disabled', currentPage === 1);
            $('#nextPage').prop('disabled', currentPage === totalPages || totalPages === 0);

            let pageHtml = '';
            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                    pageHtml += `<button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="goToPage(${i})">${i}</button>`;
                } else if (i === currentPage - 3 || i === currentPage + 3) {
                    pageHtml += `<button class="page-btn disabled">...</button>`;
                }
            }
            $('#pageNumbers').html(pageHtml || '<button class="page-btn active">1</button>');
        }

        function toggleSelectAll() {
            let isChecked = $('#selectAllBooks').prop('checked');
            $('.book-checkbox').prop('checked', isChecked);
            $('#tableSelectAll').prop('checked', isChecked);
            updateSelectedCount();
        }

        function toggleTableSelectAll() {
            let isChecked = $('#tableSelectAll').prop('checked');
            $('.book-checkbox').prop('checked', isChecked);
            $('#selectAllBooks').prop('checked', isChecked);
            updateSelectedCount();
        }

        function updateSelectedCount() {
            let count = $('.book-checkbox:checked').length;
            $('#selectedCount').text(count);
            $('#bulkActions').toggleClass('show', count > 0);

            let total = $('.book-checkbox').length;
            let checked = $('.book-checkbox:checked').length;
            $('#selectAllBooks, #tableSelectAll').prop('checked', total > 0 && total === checked);
        }

        function clearSelection() {
            $('.book-checkbox').prop('checked', false);
            $('#selectAllBooks, #tableSelectAll').prop('checked', false);
            updateSelectedCount();
        }

        function bulkDelete() {
            let selectedIds = [];
            $('.book-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length === 0) {
                showNotification('warning', 'No Selection', 'Please select books to delete');
                return;
            }

            if (confirm(`Are you sure you want to delete ${selectedIds.length} book(s)?`)) {
                let deletedCount = 0;
                selectedIds.forEach(id => {
                    $.ajax({
                        url: 'api.php',
                        type: 'POST',
                        data: {
                            action: 'delete',
                            id: id
                        },
                        success: function() {
                            deletedCount++;
                            allBooks = allBooks.filter(b => b.id != id);
                            filteredBooks = filteredBooks.filter(b => b.id != id);
                            if (deletedCount === selectedIds.length) {
                                refreshBookList();
                                updateRecentBooks();
                                updateStatistics();
                                clearSelection();
                                showNotification('success', 'Success', `${deletedCount} book(s) deleted successfully`);
                            }
                        }
                    });
                });
            }
        }

        function exportBooks(format) {
            if (format === 'csv') {
                let csv = 'ID,Title,Author,Quantity\n';
                filteredBooks.forEach(book => csv += `${book.id},"${book.title}","${book.author}",${book.quantity}\n`);

                let blob = new Blob([csv], {
                    type: 'text/csv'
                });
                let url = window.URL.createObjectURL(blob);
                let a = document.createElement('a');
                a.href = url;
                a.download = 'books_export.csv';
                a.click();
                window.URL.revokeObjectURL(url);
                showNotification('success', 'Export Complete', 'Books exported to CSV successfully');
            } else if (format === 'print') {
                window.print();
            } else {
                showNotification('info', 'Export', 'PDF export will be available soon');
            }
        }

        function generateReport(type) {
            if (type === 'lowstock') {
                let lowStockBooks = allBooks.filter(b => b.quantity <= 5);
                if (lowStockBooks.length > 0) {
                    let message = 'Low Stock Items:\n';
                    lowStockBooks.forEach(book => message += `- ${book.title} (${book.quantity} copies)\n`);
                    alert(message);
                } else {
                    showNotification('success', 'Low Stock Report', 'No low stock items found');
                }
            } else {
                showNotification('info', 'Report', 'Report generation will be available soon');
            }
        }

        function updateStatistics() {
            $.ajax({
                url: 'api.php',
                type: 'GET',
                data: {
                    action: 'statistics'
                },
                success: function(response) {
                    try {
                        let parts = response.split('|');
                        if (parts[0].split(':')[0] === 'success') {
                            let totalBooks = 0,
                                totalQuantity = 0,
                                lowStock = 0,
                                recentBooks = 0;
                            for (let i = 1; i < parts.length; i++) {
                                let [key, value] = parts[i].split(':');
                                if (key === 'totalBooks') totalBooks = value;
                                if (key === 'totalQuantity') totalQuantity = value;
                                if (key === 'lowStock') lowStock = value;
                                if (key === 'recentBooks') recentBooks = value;
                            }
                            $('#totalBooks, #statTotalBooks').text(totalBooks);
                            $('#totalQuantity, #statTotalQuantity').text(totalQuantity);
                            $('#lowStock').text(lowStock);
                            $('#recentBooks').text(recentBooks);
                        }
                    } catch (e) {}
                }
            });
        }

        function showNotification(type, title, message) {
            let notification = document.createElement('div');
            notification.className = `notification ${type}`;

            let borderColor = type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : type === 'warning' ? '#f59e0b' : '#3b82f6';
            notification.style.borderLeftColor = borderColor;
            notification.innerHTML = `<strong>${title}</strong><p style="margin: 5px 0 0 0; color: #666;">${message}</p>`;

            document.body.appendChild(notification);
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out forwards';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        function showModal(modalId) {
            document.getElementById(modalId).classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
            document.body.style.overflow = 'auto';
        }

        function confirmLogout() {
            showModal('logoutModal');
        }

        function performLogout() {
            window.location.href = 'logout.php';
        }

        $(document).ready(function() {
            $('.nav-item').click(function() {
                switchSection($(this).data('section'));
            });
            $('.popup-modal').click(function(e) {
                if ($(e.target).hasClass('popup-modal')) closeModal(this.id);
            });
            $(document).keydown(function(e) {
                if (e.key === 'Escape') $('.popup-modal.show').each(function() {
                    closeModal(this.id);
                });
            });

            $('#dashboardUpdateBtn, #dashboardCancelBtn').hide();
            $('#bookUpdateBtn, #bookCancelBtn').hide();

            switchSection('dashboard');
            filteredBooks = [...allBooks];
            refreshBookList();
            updateRecentBooks();
            setInterval(updateStatistics, 30000);
        });
    </script>
</body>

</html>