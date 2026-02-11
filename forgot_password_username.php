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

        .security-questions {
            margin-top: 20px;
        }

        .security-question {
            margin-bottom: 15px;
        }

        .security-question label {
            display: block;
            margin-bottom: 5px;
            color: #444;
            font-weight: 500;
        }

        .security-question select,
        .security-question input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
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
            <p>Enter your username and answer security questions to reset your password</p>
        </div>

        <div class="form-container">
            <div class="step-indicator">
                <div class="step active" id="step1">
                    <div class="step-number">1</div>
                    <div class="step-label">Username</div>
                </div>
                <div class="step" id="step2">
                    <div class="step-number">2</div>
                    <div class="step-label">Security Check</div>
                </div>
                <div class="step" id="step3">
                    <div class="step-number">3</div>
                    <div class="step-label">New Password</div>
                </div>
            </div>

            <div class="instructions">
                <h4><i class="fas fa-info-circle"></i> Instructions</h4>
                <p>Enter your username. If the username exists, you'll be asked security questions to verify your identity before resetting your password.</p>
            </div>

            <form method="POST" action="forgot_username_process.php" id="forgotForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" placeholder="Enter your username" required>
                    </div>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    <i class="fas fa-arrow-right"></i> Continue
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

            const username = document.getElementById('username').value;
            const submitBtn = document.getElementById('submitBtn');

            if (!username) {
                showNotification('error', 'Error', 'Please enter your username.');
                return;
            }

            if (username.length < 3) {
                showNotification('error', 'Invalid Username', 'Username must be at least 3 characters.');
                return;
            }

            submitBtn.innerHTML = '<div class="loading"></div> Verifying...';
            submitBtn.disabled = true;

            const formData = new FormData(this);

            fetch('forgot_username_process.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(result => {
                    if (result === 'user_not_found') {
                        showNotification('error', 'User Not Found', 'No account found with this username.');
                        submitBtn.innerHTML = '<i class="fas fa-arrow-right"></i> Continue';
                        submitBtn.disabled = false;
                    } else if (result === 'success') {
                        // Update step indicator
                        document.getElementById('step1').classList.remove('active');
                        document.getElementById('step1').classList.add('completed');
                        document.getElementById('step1').querySelector('.step-number').innerHTML = '<i class="fas fa-check"></i>';

                        document.getElementById('step2').classList.add('active');

                        // Show security questions form
                        showSecurityQuestionsForm(username);
                    } else {
                        showNotification('error', 'Error', result || 'An error occurred. Please try again.');
                        submitBtn.innerHTML = '<i class="fas fa-arrow-right"></i> Continue';
                        submitBtn.disabled = false;
                    }
                })
                .catch(error => {
                    showNotification('error', 'Network Error', 'Failed to connect to server. Please check your connection.');
                    submitBtn.innerHTML = '<i class="fas fa-arrow-right"></i> Continue';
                    submitBtn.disabled = false;
                });
        });

        function showSecurityQuestionsForm(username) {
            document.querySelector('.instructions').innerHTML = `
                <h4><i class="fas fa-shield-alt"></i> Security Verification</h4>
                <p>Please answer the following security questions to verify your identity. These questions are based on your registration information.</p>
            `;

            document.getElementById('forgotForm').innerHTML = `
                <input type="hidden" name="username" value="${username}">
                
                <div class="form-group">
                    <label for="security_question">Security Question</label>
                    <div class="input-with-icon">
                        <i class="fas fa-question-circle"></i>
                        <select id="security_question" name="security_question" required>
                            <option value="">Select a security question</option>
                            <option value="What is your favorite book?">What is your favorite book?</option>
                            <option value="What city were you born in?">What city were you born in?</option>
                            <option value="What is your mother's maiden name?">What is your mother's maiden name?</option>
                            <option value="What was your first pet's name?">What was your first pet's name?</option>
                            <option value="What is your favorite author?">What is your favorite author?</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="security_answer">Your Answer</label>
                    <div class="input-with-icon">
                        <i class="fas fa-key"></i>
                        <input type="text" id="security_answer" name="security_answer" placeholder="Enter your answer" required>
                    </div>
                </div>

                <button type="button" class="submit-btn" id="verifyBtn">
                    <i class="fas fa-check-circle"></i> Verify & Continue
                </button>

                <div class="back-to-login">
                    <i class="fas fa-arrow-left"></i> <a href="login.php">Back to Login</a>
                </div>
            `;

            // Add event listener to verify button
            document.getElementById('verifyBtn').addEventListener('click', function() {
                verifySecurityQuestions(username);
            });
        }

        function verifySecurityQuestions(username) {
            const question = document.getElementById('security_question').value;
            const answer = document.getElementById('security_answer').value;
            const verifyBtn = document.getElementById('verifyBtn');

            if (!question || !answer) {
                showNotification('error', 'Missing Information', 'Please select a question and provide an answer.');
                return;
            }

            verifyBtn.innerHTML = '<div class="loading"></div> Verifying...';
            verifyBtn.disabled = true;

            const formData = new FormData();
            formData.append('username', username);
            formData.append('security_question', question);
            formData.append('security_answer', answer);
            formData.append('verify', 'true');

            fetch('forgot_username_process.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(result => {
                    if (result === 'verified') {
                        // Update step indicator
                        document.getElementById('step2').classList.remove('active');
                        document.getElementById('step2').classList.add('completed');
                        document.getElementById('step2').querySelector('.step-number').innerHTML = '<i class="fas fa-check"></i>';

                        document.getElementById('step3').classList.add('active');

                        // Show new password form
                        showNewPasswordForm(username);
                    } else if (result === 'incorrect') {
                        showNotification('error', 'Incorrect Answer', 'Your answer is incorrect. Please try again.');
                        verifyBtn.innerHTML = '<i class="fas fa-check-circle"></i> Verify & Continue';
                        verifyBtn.disabled = false;
                    } else {
                        showNotification('error', 'Verification Failed', result || 'Verification failed. Please try again.');
                        verifyBtn.innerHTML = '<i class="fas fa-check-circle"></i> Verify & Continue';
                        verifyBtn.disabled = false;
                    }
                })
                .catch(error => {
                    showNotification('error', 'Network Error', 'Failed to connect to server.');
                    verifyBtn.innerHTML = '<i class="fas fa-check-circle"></i> Verify & Continue';
                    verifyBtn.disabled = false;
                });
        }

        function showNewPasswordForm(username) {
            document.querySelector('.instructions').innerHTML = `
                <h4><i class="fas fa-lock"></i> Create New Password</h4>
                <p>Enter your new password. Make sure it's strong and secure.</p>
                <ul style="margin-left: 20px; color: #666; font-size: 0.85rem; margin-top: 10px;">
                    <li>At least 8 characters long</li>
                    <li>Contains both letters and numbers</li>
                    <li>Use uppercase and lowercase letters</li>
                </ul>
            `;

            document.getElementById('forgotForm').innerHTML = `
                <input type="hidden" name="username" value="${username}">
                
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="new_password" name="new_password" placeholder="Enter new password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('new_password', this)" style="background: none; border: none; position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #777;">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div id="passwordStrength" style="font-size: 0.85rem; margin-top: 5px;"></div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('confirm_password', this)" style="background: none; border: none; position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #777;">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div id="passwordMatch" style="font-size: 0.85rem; margin-top: 5px;"></div>
                </div>

                <button type="button" class="submit-btn" id="resetBtn" style="background: linear-gradient(to right, #2ecc71, #27ae60);">
                    <i class="fas fa-save"></i> Reset Password
                </button>

                <div class="back-to-login">
                    <i class="fas fa-arrow-left"></i> <a href="login.php">Back to Login</a>
                </div>
            `;

            // Add password strength checker
            document.getElementById('new_password').addEventListener('input', checkPasswordStrength);
            document.getElementById('confirm_password').addEventListener('input', checkPasswordMatch);

            // Add event listener to reset button
            document.getElementById('resetBtn').addEventListener('click', function() {
                resetPassword(username);
            });
        }

        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            button.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        }

        function checkPasswordStrength() {
            const password = document.getElementById('new_password').value;
            const strengthDiv = document.getElementById('passwordStrength');

            if (!password) {
                strengthDiv.textContent = '';
                strengthDiv.style.color = '';
                return;
            }

            let strength = 0;
            if (password.length >= 8) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[a-z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;

            if (strength < 50) {
                strengthDiv.textContent = 'Weak password';
                strengthDiv.style.color = '#e74c3c';
            } else if (strength < 75) {
                strengthDiv.textContent = 'Medium password';
                strengthDiv.style.color = '#f39c12';
            } else {
                strengthDiv.textContent = 'Strong password';
                strengthDiv.style.color = '#2ecc71';
            }
        }

        function checkPasswordMatch() {
            const password = document.getElementById('new_password').value;
            const confirm = document.getElementById('confirm_password').value;
            const matchDiv = document.getElementById('passwordMatch');

            if (!confirm) {
                matchDiv.textContent = '';
                matchDiv.style.color = '';
                return;
            }

            if (password === confirm) {
                matchDiv.textContent = '✓ Passwords match';
                matchDiv.style.color = '#2ecc71';
            } else {
                matchDiv.textContent = '✗ Passwords do not match';
                matchDiv.style.color = '#e74c3c';
            }
        }

        function resetPassword(username) {
            const password = document.getElementById('new_password').value;
            const confirm = document.getElementById('confirm_password').value;
            const resetBtn = document.getElementById('resetBtn');

            // Password validation
            const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*#?&]{8,}$/;

            if (!passwordRegex.test(password)) {
                showNotification('error', 'Invalid Password', 'Password must be at least 8 characters with letters and numbers.');
                return;
            }

            if (password !== confirm) {
                showNotification('error', 'Password Mismatch', 'Passwords do not match.');
                return;
            }

            resetBtn.innerHTML = '<div class="loading"></div> Resetting...';
            resetBtn.disabled = true;

            const formData = new FormData();
            formData.append('username', username);
            formData.append('new_password', password);
            formData.append('confirm_password', confirm);
            formData.append('reset', 'true');

            fetch('forgot_username_process.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(result => {
                    if (result === 'success') {
                        showNotification('success', 'Password Reset', 'Your password has been successfully reset!');

                        // Update step indicator
                        document.getElementById('step3').classList.remove('active');
                        document.getElementById('step3').classList.add('completed');
                        document.getElementById('step3').querySelector('.step-number').innerHTML = '<i class="fas fa-check"></i>';

                        // Show success message
                        document.getElementById('forgotForm').innerHTML = `
                            <div style="text-align: center; padding: 30px;">
                                <i class="fas fa-check-circle" style="font-size: 4rem; color: #2ecc71; margin-bottom: 20px;"></i>
                                <h3 style="color: #2ecc71; margin-bottom: 15px;">Password Reset Successful!</h3>
                                <p style="color: #666; margin-bottom: 25px;">Your password has been successfully reset. You can now login with your new password.</p>
                                <a href="login.php" class="submit-btn" style="text-decoration: none; display: inline-block;">
                                    <i class="fas fa-sign-in-alt"></i> Go to Login
                                </a>
                            </div>
                        `;
                    } else if (result === 'weak_password') {
                        showNotification('error', 'Weak Password', 'Password does not meet requirements.');
                        resetBtn.innerHTML = '<i class="fas fa-save"></i> Reset Password';
                        resetBtn.disabled = false;
                    } else {
                        showNotification('error', 'Reset Failed', result || 'Failed to reset password. Please try again.');
                        resetBtn.innerHTML = '<i class="fas fa-save"></i> Reset Password';
                        resetBtn.disabled = false;
                    }
                })
                .catch(error => {
                    showNotification('error', 'Network Error', 'Failed to connect to server.');
                    resetBtn.innerHTML = '<i class="fas fa-save"></i> Reset Password';
                    resetBtn.disabled = false;
                });
        }

        // Check for URL parameters
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');

            if (status === 'reset_success') {
                showNotification('success', 'Password Reset', 'Your password has been successfully reset. You can now login.');
            }
        });
    </script>
</body>

</html>