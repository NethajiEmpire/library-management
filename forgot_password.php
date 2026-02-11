<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Library Management System</title>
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
            max-width: 500px;
            width: 100%;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            position: relative;
            z-index: 1;
        }

        .header {
            background: linear-gradient(rgba(37, 117, 252, 0.9), rgba(106, 17, 203, 0.9));
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .header i {
            font-size: 3.5rem;
            margin-bottom: 20px;
            color: #ffcc00;
        }

        .header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.95;
            line-height: 1.5;
        }

        .form-container {
            padding: 40px 50px;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
        }

        .step-indicator::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 10%;
            right: 10%;
            height: 2px;
            background: #e0e0e0;
            z-index: 1;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 8px;
            transition: all 0.3s;
        }

        .step.active .step-number {
            background: #2575fc;
            color: white;
            transform: scale(1.1);
        }

        .step.completed .step-number {
            background: #2ecc71;
            color: white;
        }

        .step.completed .step-number i {
            font-size: 1.2rem;
        }

        .step-label {
            font-size: 0.9rem;
            color: #666;
            font-weight: 500;
        }

        .step.active .step-label {
            color: #2575fc;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #444;
            font-weight: 600;
            font-size: 1rem;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
            font-size: 1.2rem;
        }

        .input-with-icon input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
            outline: none;
        }

        .input-with-icon input:focus {
            border-color: #2575fc;
            box-shadow: 0 0 0 3px rgba(37, 117, 252, 0.1);
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(to right, #2575fc, #6a11cb);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(37, 117, 252, 0.2);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .back-to-login {
            text-align: center;
            margin-top: 25px;
            color: #666;
        }

        .back-to-login a {
            color: #2575fc;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .back-to-login a:hover {
            color: #6a11cb;
            text-decoration: underline;
        }

        .instructions {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            border-left: 4px solid #2575fc;
        }

        .instructions h4 {
            color: #2575fc;
            margin-bottom: 8px;
            font-size: 1rem;
        }

        .instructions p {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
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

        .notification.info {
            border-left-color: #3498db;
            background: linear-gradient(90deg, #e3f2fd 0%, white 100%);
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

        .notification.info .notification-icon {
            background: #3498db;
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

        @media (max-width: 768px) {
            .container {
                max-width: 90%;
            }

            .form-container {
                padding: 30px 25px;
            }

            .header {
                padding: 30px 20px;
            }

            .header h1 {
                font-size: 1.8rem;
            }
        }

        /* Loading Animation */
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
    </style>
</head>

<body>
    <div class="bg-circle circle-1"></div>
    <div class="bg-circle circle-2"></div>
    <div class="bg-circle circle-3"></div>

    <div class="notification-container" id="notificationContainer"></div>

    <div class="container">
        <div class="header">
            <i class="fas fa-key"></i>
            <h1>Reset Your Password</h1>
            <p>Enter your email address and we'll send you instructions to reset your password</p>
        </div>

        <div class="form-container">
            <div class="step-indicator">
                <div class="step active" id="step1">
                    <div class="step-number">1</div>
                    <div class="step-label">Enter Email</div>
                </div>
                <div class="step" id="step2">
                    <div class="step-number">2</div>
                    <div class="step-label">Check Email</div>
                </div>
                <div class="step" id="step3">
                    <div class="step-number">3</div>
                    <div class="step-label">New Password</div>
                </div>
            </div>

            <div class="instructions">
                <h4><i class="fas fa-info-circle"></i> Instructions</h4>
                <p>Enter the email address associated with your account. We'll send you a secure link to reset your password.</p>
            </div>

            <form method="POST" action="forgot_process.php" id="forgotForm">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                    </div>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    <i class="fas fa-paper-plane"></i> Send Reset Link
                </button>

                <div class="back-to-login">
                    <i class="fas fa-arrow-left"></i> <a href="login.php">Back to Login</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Notification System
        function showNotification(type, title, message, duration = 5000) {
            const container = document.getElementById('notificationContainer');

            const notification = document.createElement('div');
            notification.className = `notification ${type}`;

            let iconClass = 'fas fa-check-circle';
            if (type === 'error') iconClass = 'fas fa-exclamation-circle';
            if (type === 'info') iconClass = 'fas fa-info-circle';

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

        // Form submission
        document.getElementById('forgotForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const submitBtn = document.getElementById('submitBtn');

            if (!email) {
                showNotification('error', 'Error', 'Please enter your email address.');
                return;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showNotification('error', 'Invalid Email', 'Please enter a valid email address.');
                return;
            }

            submitBtn.innerHTML = '<div class="loading"></div> Sending...';
            submitBtn.disabled = true;

            const formData = new FormData(this);

            fetch('forgot_process.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(result => {
                    if (result === 'success') {
                        document.getElementById('step1').classList.remove('active');
                        document.getElementById('step1').classList.add('completed');
                        document.getElementById('step1').querySelector('.step-number').innerHTML = '<i class="fas fa-check"></i>';

                        document.getElementById('step2').classList.add('active');

                        document.querySelector('.instructions').innerHTML = `
                        <h4><i class="fas fa-envelope-open-text"></i> Check Your Email</h4>
                        <p>We've sent password reset instructions to <strong>${email}</strong>. Please check your inbox and follow the link to reset your password.</p>
                        <p style="margin-top: 10px; font-size: 0.85rem; color: #666;">
                            <i class="fas fa-clock"></i> The link will expire in 1 hour.
                        </p>
                    `;

                        document.getElementById('forgotForm').innerHTML = `
                        <div class="form-group">
                            <label>Didn't receive the email?</label>
                            <div style="text-align: center; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                                <p style="color: #666; margin-bottom: 15px;">Check your spam folder or</p>
                                <button type="button" class="submit-btn" onclick="resendEmail('${email}')" style="width: auto; padding: 10px 20px;">
                                    <i class="fas fa-redo"></i> Resend Email
                                </button>
                            </div>
                        </div>
                        <div class="back-to-login">
                            <i class="fas fa-arrow-left"></i> <a href="login.php">Back to Login</a>
                        </div>
                    `;

                        showNotification('success', 'Email Sent!', 'Check your inbox for password reset instructions.');
                    } else if (result === 'email_not_found') {
                        showNotification('error', 'Email Not Found', 'No account found with this email address.');
                    } else if (result === 'email_error') {
                        showNotification('error', 'Email Error', 'Failed to send email. Please contact administrator.');
                    } else {
                        showNotification('error', 'Error', result || 'An error occurred. Please try again.');
                    }

                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Reset Link';
                    submitBtn.disabled = false;
                })
                .catch(error => {
                    showNotification('error', 'Network Error', 'Failed to connect to server. Please check your connection.');
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Reset Link';
                    submitBtn.disabled = false;
                });
        });

        function resendEmail(email) {
            showNotification('info', 'Resending', 'Sending password reset email...');

            fetch('forgot_process.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'email=' + encodeURIComponent(email) + '&resend=true'
                })
                .then(response => response.text())
                .then(result => {
                    if (result === 'success') {
                        showNotification('success', 'Email Resent!', 'Password reset email has been sent again.');
                    } else {
                        showNotification('error', 'Error', 'Failed to resend email.');
                    }
                });
        }

        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');

            if (status === 'expired') {
                showNotification('error', 'Link Expired', 'The password reset link has expired. Please request a new one.');
            } else if (status === 'invalid') {
                showNotification('error', 'Invalid Link', 'The password reset link is invalid. Please request a new one.');
            } else if (status === 'used') {
                showNotification('error', 'Link Used', 'This password reset link has already been used.');
            } else if (status === 'success') {
                showNotification('success', 'Password Reset', 'Your password has been successfully reset. You can now login.');
            }
        });
    </script>
</body>

</html>