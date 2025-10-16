<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$error = '';

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = authenticateCustomer($pdo, $username, $password);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = 'customer';
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['username'] = $user['username'];
        header('Location: customer_dashboard.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login - MediQuick</title>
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
                <div class="login-form">
                    <h2>Customer Login</h2>

                    <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn">Login</button>
                    </form>

                    <div class="login-help">
                        <p><strong>Demo Credentials:</strong></p>
                        <p>Username: <code>customer</code></p>
                        <p>Password: <code>customer123</code></p>
                        <p>Don't have an account? <a href="customer_register.php">Register here</a></p>
                    </div>

                    <a href="login_selection.php" class="back-btn">← Back to Login Selection</a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>