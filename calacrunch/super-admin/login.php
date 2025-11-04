<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="login-container">
        <!-- Left side - Image -->
        <div class="login-image">
            <div class="image-content">
                <h1>Welcome back</h1>
                <p>Enter your credentials to access your account</p>
            </div>
            <!-- Replace 'your-image.jpg' with your actual image path -->
            <img src="../img/login.png" alt="Login illustration" class="login-img">
        </div>

        <!-- Right side - Login form -->
        <div class="login-form-container">
            <div class="login-form">
                <div class="form-header">
                    <h2>Sign in</h2>
                    <p>Please enter your credentials to continue</p>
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

                <form method="POST" action="auth.php" id="loginForm">
                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input 
                            type="email" 
                            id="email"
                            name="email" 
                            placeholder="Enter your email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input 
                            type="password" 
                            id="password"
                            name="password" 
                            placeholder="Enter your password"
                            required
                        >
                    </div>

                    <button type="submit" class="login-btn" id="loginBtn">
                        <span class="btn-text">Sign in</span>
                        <span class="btn-spinner" id="spinner">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 12a9 9 0 11-6.219-8.56"/>
                            </svg>
                        </span>
                    </button>
                </form>

                <div class="form-footer">
                    <p>Don't have an account yet? <a href="register.php">click here</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('loginBtn');
            const spinner = document.getElementById('spinner');
            const btnText = document.querySelector('.btn-text');
            
            btn.disabled = true;
            btn.classList.add('loading');
            spinner.style.display = 'inline-block';
            btnText.textContent = 'Signing in...';
        });
    </script>
</body>
</html>