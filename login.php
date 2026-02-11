<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Library Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background Elements */
        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            z-index: 0;
        }

        .circle-1 {
            width: 300px;
            height: 300px;
            top: -150px;
            right: -150px;
        }

        .circle-2 {
            width: 200px;
            height: 200px;
            bottom: -100px;
            left: -100px;
        }

        .circle-3 {
            width: 150px;
            height: 150px;
            top: 50%;
            left: 10%;
        }

        .container {
            display: flex;
            max-width: 1100px;
            width: 100%;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            position: relative;
            z-index: 1;
        }

        .left-panel {
            flex: 1;
            background: linear-gradient(rgba(37, 117, 252, 0.9), rgba(106, 17, 203, 0.9)),
                url('https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .welcome-text {
            position: relative;
            z-index: 2;
        }

        .welcome-text h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            font-weight: 800;
            line-height: 1.2;
        }

        .welcome-text p {
            font-size: 1.2rem;
            line-height: 1.6;
            margin-bottom: 40px;
            opacity: 0.95;
        }

        .highlight {
            color: #ffcc00;
            font-weight: 700;
        }

        .features {
            list-style: none;
            margin-top: 40px;
        }

        .features li {
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            font-size: 1.1rem;
        }

        .features i {
            margin-right: 15px;
            font-size: 1.3rem;
            color: #ffcc00;
            background: rgba(255, 204, 0, 0.1);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .right-panel {
            flex: 1;
            padding: 70px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
        }

        .logo i {
            font-size: 2.5rem;
            color: #2575fc;
            margin-right: 15px;
        }

        .logo h2 {
            color: #333;
            font-size: 2rem;
            font-weight: 700;
        }

        .form-header {
            margin-bottom: 40px;
        }

        .form-header h2 {
            color: #333;
            font-size: 2.2rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .form-header p {
            color: #666;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 30px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #444;
            font-weight: 600;
            font-size: 1rem;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
            font-size: 1.2rem;
        }

        .input-with-icon input {
            width: 100%;
            padding: 18px 20px 18px 55px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1.1rem;
            transition: all 0.3s;
            outline: none;
        }

        .input-with-icon input:focus {
            border-color: #2575fc;
            box-shadow: 0 0 0 4px rgba(37, 117, 252, 0.15);
        }

        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #777;
            cursor: pointer;
            font-size: 1.2rem;
            transition: color 0.3s;
        }

        .password-toggle:hover {
            color: #2575fc;
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(to right, #2575fc, #6a11cb);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(37, 117, 252, 0.25);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }

        .submit-btn:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }

        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }

            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }

        .login-footer {
            text-align: center;
            margin-top: 35px;
            color: #666;
            font-size: 1rem;
        }

        .login-footer a {
            color: #2575fc;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
            display: inline-block;
            padding: 5px 10px;
            border-radius: 6px;
        }

        .login-footer a:hover {
            color: #6a11cb;
            background: rgba(37, 117, 252, 0.1);
        }

        @media (max-width: 992px) {
            .container {
                flex-direction: column;
                max-width: 600px;
            }

            .left-panel {
                padding: 50px 40px;
            }

            .right-panel {
                padding: 50px 40px;
            }

            .welcome-text h1 {
                font-size: 2.5rem;
            }
        }

        /* Notification System */
        .notification-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            max-width: 350px;
        }

        .notification {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            transform: translateX(400px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border-left: 5px solid;
        }

        .notification.show {
            transform: translateX(0);
            opacity: 1;
        }

        .notification.success {
            border-left-color: #2ecc71;
            background: linear-gradient(90deg, #f0f9f0 0%, white 100%);
        }

        .notification.error {
            border-left-color: #e74c3c;
            background: linear-gradient(90deg, #fdeded 0%, white 100%);
        }

        .notification.warning {
            border-left-color: #f39c12;
            background: linear-gradient(90deg, #fef9e7 0%, white 100%);
        }

        .notification-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .notification.success .notification-icon {
            background: #2ecc71;
            color: white;
        }

        .notification.error .notification-icon {
            background: #e74c3c;
            color: white;
        }

        .notification.warning .notification-icon {
            background: #f39c12;
            color: white;
        }

        .notification-content {
            flex: 1;
        }

        .notification-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .notification-message {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .notification-close {
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            font-size: 1.2rem;
            margin-left: 10px;
            transition: color 0.3s;
        }

        .notification-close:hover {
            color: #333;
        }

        .progress-bar {
            height: 4px;
            background: rgba(0, 0, 0, 0.1);
            border-radius: 2px;
            margin-top: 10px;
            overflow: hidden;
        }

        .progress {
            height: 100%;
            width: 100%;
            background: currentColor;
            border-radius: 2px;
            animation: progress 5s linear forwards;
        }

        @keyframes progress {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }

        .notification.success .progress {
            color: #2ecc71;
        }

        .notification.error .progress {
            color: #e74c3c;
        }

        .notification.warning .progress {
            color: #f39c12;
        }

        /* Remember Me Checkbox */
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 0.95rem;
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #2575fc;
        }

        .forgot-password {
            color: #2575fc;
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s;
        }

        .forgot-password:hover {
            color: #6a11cb;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="bg-circle circle-1"></div>
    <div class="bg-circle circle-2"></div>
    <div class="bg-circle circle-3"></div>

    <div class="notification-container" id="notificationContainer"></div>

    <div class="container">
        <div class="left-panel">
            <div class="welcome-text">
                <h1>Welcome Back to <span class="highlight">LibraManage</span></h1>
                <p>Access your personal library, continue reading your favorite books, and discover new recommendations tailored just for you.</p>

                <ul class="features">
                    <li><i class="fas fa-book"></i> Access your personal bookshelf</li>
                    <li><i class="fas fa-chart-line"></i> Track reading statistics</li>
                    <li><i class="fas fa-bell"></i> Get personalized recommendations</li>
                    <li><i class="fas fa-star"></i> Rate and review books</li>
                    <li><i class="fas fa-users"></i> Join reading communities</li>
                </ul>
            </div>
        </div>

        <div class="right-panel">
            <div class="logo">
                <i class="fas fa-book-open"></i>
                <h2>LibraManage</h2>
            </div>

            <div class="form-header">
                <h2>Welcome Back!</h2>
                <p>Sign in to continue your reading journey</p>
            </div>

            <form method="POST" action="login_process.php" id="loginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" placeholder="Enter your username" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="remember-forgot">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <!-- <a href="#" class="forgot-password">Forgot password?</a> -->
                    <a href="forgot_password_username.php" class="forgot-password">Forgot password?</a>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>

                <div class="login-footer">
                    Don't have an account? <a href="register.php">Create one now</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });

        // Notification System
        function showNotification(type, title, message, duration = 5000) {
            const container = document.getElementById('notificationContainer');

            const notification = document.createElement('div');
            notification.className = `notification ${type}`;

            let iconClass = 'fas fa-check-circle';
            if (type === 'error') iconClass = 'fas fa-exclamation-circle';
            if (type === 'warning') iconClass = 'fas fa-exclamation-triangle';

            notification.innerHTML = `
                <div class="notification-icon">
                    <i class="${iconClass}"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">${title}</div>
                    <div class="notification-message">${message}</div>
                    <div class="progress-bar">
                        <div class="progress"></div>
                    </div>
                </div>
                <button class="notification-close">
                    <i class="fas fa-times"></i>
                </button>
            `;

            container.appendChild(notification);

            setTimeout(() => {
                notification.classList.add('show');
            }, 10);

            const timer = setTimeout(() => {
                removeNotification(notification);
            }, duration);

            const closeBtn = notification.querySelector('.notification-close');
            closeBtn.addEventListener('click', () => {
                clearTimeout(timer);
                removeNotification(notification);
            });

            notification.addEventListener('click', (e) => {
                if (!e.target.closest('.notification-close')) {
                    clearTimeout(timer);
                    removeNotification(notification);
                }
            });
        }

        function removeNotification(notification) {
            notification.classList.remove('show');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 400);
        }

        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const error = urlParams.get('error');
            const success = urlParams.get('success');
            const loggedout = urlParams.get('loggedout');

            // Map error codes to messages (NO decodeURIComponent needed)
            const errorMessages = {
                'InvalidLogin': 'Invalid username or password. Please try again.',
                'DatabaseError': 'Database error. Please try again later.',
                'PasswordMismatch': 'Passwords do not match!',
                'UsernameExists': 'Username already exists! Please choose a different username.',
                'RegistrationComplete': 'Registration Successful! You can now login.'
            };

            const successMessages = {
                'RegistrationComplete': 'Registration Successful! You can now login.',
                'LoggedOut': 'You have been successfully logged out.'
            };

            if (error) {
                // Use the error code to get the message
                const message = errorMessages[error] || 'An error occurred';
                showNotification('error', 'Login Failed', message);
                window.history.replaceState({}, document.title, window.location.pathname);
            }

            if (success) {
                // Use the success code to get the message
                const message = successMessages[success] || 'Success!';
                showNotification('success', 'Success!', message);
                window.history.replaceState({}, document.title, window.location.pathname);
            }

            if (loggedout) {
                showNotification('success', 'Logged Out', 'You have been successfully logged out.');
                window.history.replaceState({}, document.title, window.location.pathname);
            }

            const registered = urlParams.get('registered');
            if (registered) {
                showNotification('success', 'Account Created!', 'Your account has been created successfully. Please login.');
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        });

        // Form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            if (username.trim() === '') {
                e.preventDefault();
                showNotification('error', 'Missing Username', 'Please enter your username.');
                return;
            }

            if (password.trim() === '') {
                e.preventDefault();
                showNotification('error', 'Missing Password', 'Please enter your password.');
                return;
            }
        });

        setTimeout(() => {
            showNotification('success', 'Welcome!', 'Please login to access your library.', 3000);
        }, 1000);

        document.querySelector('.forgot-password').addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = 'forgot_password_username.php';
        });
        // document.querySelector('.forgot-password').addEventListener('click', function(e) {
        //     e.preventDefault();
        //     showNotification('info', 'Forgot Password', 'Please contact the administrator to reset your password.', 6000);
        // });
    </script>
</body>

</html>