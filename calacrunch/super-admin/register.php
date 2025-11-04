<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="admin.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* Password requirements styles */
        .password-requirements {
            font-size: 0.9rem;
            margin-top: 8px;
            padding-left: 0;
        }
        .password-requirements li {
            list-style: none;
            color: #999;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: color 0.3s ease;
        }
        .password-requirements li i {
            transition: color 0.3s ease;
        }
        .password-requirements li.valid {
            color: #28a745;
        }
        .password-requirements li.valid i {
            color: #28a745;
        }

        .form-row {
            display: flex;
            gap: 16px;
            width: 100%;
        }

        .form-group.half {
            flex: 1;
        }

        /* Password input wrapper */
        .password-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-input-wrapper input {
            width: 100%;
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            color: #999;
            font-size: 1.1rem;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.3s ease;
        }

        .toggle-password:hover {
            color: #333;
        }

        /* Stack on small screens */
        @media (max-width: 600px) {
            .form-row {
                flex-direction: column;
            }
        }

    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left side - Image -->
        <div class="login-image">
            <div class="image-content">
                <h1>Create an account</h1>
                <p>Sign up to start ordering cookies</p>
            </div>
            <img src="../img/login.png" alt="Register illustration" class="login-img">
        </div>

        <!-- Right side - Register form -->
        <div class="login-form-container">
            <div class="login-form">
                <div class="form-header">
                    <h2>Register</h2>
                    <p>Please enter your details to continue</p>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="error-message">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="register_action.php" id="registerForm">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input 
                            type="text" 
                            id="name"
                            name="name" 
                            placeholder="Enter your full name"
                            required
                        >
                    </div>

                  <div class="form-row">
                        <div class="form-group half">
                            <label for="email">Email address</label>
                            <input 
                                type="email" 
                                id="email"
                                name="email" 
                                placeholder="Enter your email"
                                required
                            >
                        </div>

                        <div class="form-group half">
                            <label for="mobile">Mobile number</label>
                            <input 
                                type="tel"
                                id="mobile"
                                name="mobile"
                                placeholder="09XXXXXXXXX"
                                pattern="^09\d{9}$"
                                maxlength="11"
                                 inputmode="numeric"
                                 oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                required
                            >
                        </div>
                    </div>


                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-input-wrapper">
                            <input 
                                type="password" 
                                id="password"
                                name="password" 
                                placeholder="Enter your password"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword('password', this)">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        <!-- Password Requirements -->
                        <ul class="password-requirements" id="passwordRequirements">
                            <li id="req-length"><i class="fa-solid fa-circle-xmark"></i> At least 8 characters</li>
                            <li id="req-uppercase"><i class="fa-solid fa-circle-xmark"></i> At least 1 uppercase letter</li>
                            <li id="req-number"><i class="fa-solid fa-circle-xmark"></i> At least 1 number</li>
                            <li id="req-special"><i class="fa-solid fa-circle-xmark"></i> At least 1 special character (!@#$%^&_*)</li>
                        </ul>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <div class="password-input-wrapper">
                            <input 
                                type="password" 
                                id="confirm_password"
                                name="confirm_password" 
                                placeholder="Re-enter your password"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password', this)">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="login-btn" id="registerBtn">
                        <span class="btn-text">Sign up</span>
                        <span class="btn-spinner" id="spinner">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 12a9 9 0 11-6.219-8.56"/>
                            </svg>
                        </span>
                    </button>
                </form>

                <div class="form-footer">
                    <p>Already have an account? <a href="login.php">Sign in</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        const passwordInput = document.getElementById('password');
        const requirements = [
            { id: 'req-length', regex: /.{8,}/ },
            { id: 'req-uppercase', regex: /[A-Z]/ },
            { id: 'req-number', regex: /\d/ },
            { id: 'req-special', regex: /[!@#$%^&*_]/ },
        ];

        passwordInput.addEventListener('input', function () {
            const value = passwordInput.value;

            requirements.forEach(req => {
                const li = document.getElementById(req.id);
                const icon = li.querySelector('i');
                if (req.regex.test(value)) {
                    li.classList.add('valid');
                    icon.classList.remove('fa-circle-xmark');
                    icon.classList.add('fa-circle-check');
                } else {
                    li.classList.remove('valid');
                    icon.classList.remove('fa-circle-check');
                    icon.classList.add('fa-circle-xmark');
                }
            });
        });

        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                alert("Passwords do not match!");
                return false;
            }

            // Check all requirements met
            const allValid = requirements.every(req => document.getElementById(req.id).classList.contains('valid'));
            if (!allValid) {
                e.preventDefault();
                alert("Password must meet all requirements!");
                return false;
            }

            const btn = document.getElementById('registerBtn');
            const spinner = document.getElementById('spinner');
            const btnText = document.querySelector('.btn-text');
            
            btn.disabled = true;
            btn.classList.add('loading');
            spinner.style.display = 'inline-block';
            btnText.textContent = 'Signing up...';
        });
    </script>
</body>
</html>