<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1><a href="index.php">🏥 MediQuick</a></h1>
                </div>
            </div>
        </div>
    </header>

    <main class="main">
        <section class="page">
            <div class="container">
                <div class="login-selection">
                    <h2>Login to Your Account</h2>
                    <p>Please select your account type to continue</p>
                    <div class="login-options">
                        <div class="login-option">
                            <h3>👤 Customer Login</h3>
                            <p>Track your orders and purchase history</p>
                            <a href="customer_login.php" class="btn">Login as Customer</a>
                        </div>
                        <div class="login-option">
                            <h3>💊 Pharmacist Login</h3>
                            <p>Manage medicines and inventory</p>
                            <a href="pharmacist_login.php" class="btn">Login as Pharmacist</a>
                        </div>
                        <div class="login-option">
                            <h3>👨‍💼 Admin Login</h3>
                            <p>Manage pharmacists and view reports</p>
                            <a href="admin_login.php" class="btn">Login as Admin</a>
                        </div>
                    </div>
                    <div class="register-link">
                        <p>Don't have a customer account? <a href="customer_register.php">Register here</a></p>
                    </div>
                    <a href="index.php" class="back-btn">← Back to Home</a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>