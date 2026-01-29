<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - My Studio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --brown: #8B4513;
            --bronze: #CD7F32;
            --ivory: #FFFFF0;
            --beige: #F5F5DC;
        }
        body {
            background: linear-gradient(135deg, var(--ivory), var(--beige));
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
        }
        .login-header {
            background: linear-gradient(135deg, var(--brown), var(--bronze));
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .login-body {
            padding: 2rem;  
        }
        .btn-login {
            background: linear-gradient(135deg, var(--bronze), var(--brown));
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .form-control:focus {
            border-color: var(--bronze);
            box-shadow: 0 0 0 0.2rem rgba(205, 127, 50, 0.25);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-card">
                    <div class="login-header">
                        <i class="bi bi-shield-lock display-4 mb-3"></i>
                        <h3>Admin Portal</h3>
                        <p class="mb-0">My Studio Management System</p>
                    </div>
                    <div class="login-body">
                        <?php if (!empty($login_error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo htmlspecialchars($login_error); ?>
                            </div>
                        <?php endif; ?>

                        <form id="adminLoginForm">
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-person"></i> Username
                                </label>
                                <input type="text" class="form-control" id="email" name="email" placeholder="admin@gmail.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock"></i> Password
                                </label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe">
                                <label class="form-check-label" for="rememberMe">
                                    Remember me
                                </label>
                            </div>

                            <button type="submit" class="btn btn-login w-100 mb-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                            </button>
                        </form>
                        <div id="loginMessage" class="mt-3"></div>

                        <div class="text-center">
                            <a href="#" class="text-decoration-none text-muted">
                                <small>Forgot password?</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check if admin is already logged in
        const adminUser = JSON.parse(localStorage.getItem('adminUser'));
        if (adminUser) {
            window.location.href = 'dashboard.php';
            return;
        }
        // Default admin if not exists
        if (!localStorage.getItem('adminUser')) {
            const defaultAdmin = {
                username: 'admin@gmail.com',
                password: 'admin123',
                name: 'Administrator',
                role: 'admin'
            };
            localStorage.setItem('adminUser', JSON.stringify(defaultAdmin));
        }
        document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const username = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const adminUser = JSON.parse(localStorage.getItem('adminUser'));
            if (adminUser && adminUser.username === username && adminUser.password === password) {
                localStorage.setItem('currentAdmin', JSON.stringify(adminUser));
                document.getElementById('loginMessage').innerHTML = '<div class="alert alert-success">Login successful! Redirecting...</div>';
                setTimeout(() => window.location.href = 'dashboard.php', 1000);
            } else {
                document.getElementById('loginMessage').innerHTML = '<div class="alert alert-danger">Invalid username or password.</div>';
            }
        });
    });
    </script>
</body>
</html>
