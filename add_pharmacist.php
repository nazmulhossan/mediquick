<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requireAdmin();

$error = '';

if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $name = trim($_POST['name']);
    $employee_id = trim($_POST['employee_id']);

    if ($username && $password && $name && $employee_id) {
        $stmt = $pdo->prepare("SELECT id FROM pharmacists WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'Username already exists. Please choose a different username.';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM pharmacists WHERE employee_id = ?");
            $stmt->execute([$employee_id]);

            if ($stmt->fetch()) {
                $error = 'Employee ID already exists. Please use a different employee ID.';
            } else {
                if (addPharmacist($pdo, $username, $password, $name, $employee_id)) {
                    $_SESSION['success_message'] = 'Pharmacist added successfully!';
                    header('Location: manage_pharmacists.php');
                    exit();
                } else {
                    $error = 'Failed to add pharmacist. Please try again.';
                }
            }
        }
    } else {
        $error = 'Please fill all required fields.';
    }
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Pharmacist - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>🏥 MediQuick</h1>
                    <p class="tagline">Add New Pharmacist</p>
                </div>
                <nav class="nav">
                    <a href="admin_dashboard.php" class="nav-btn">Dashboard</a>
                    <a href="manage_pharmacists.php" class="nav-btn">Manage Pharmacists</a>
                    <a href="transactions.php" class="nav-btn">Transactions</a>
                    <a href="admin_inventory.php" class="nav-btn">Inventory</a>
                    <a href="logout.php" class="nav-btn logout-btn">Logout</a>
                </nav>
            </div>
        </div>
    </header>



    <main class="main">
        <section class="page">
            <div class="container">
                <div class="breadcrumb">
                    <a href="manage_pharmacists.php" class="back-btn">← Back to Manage Pharmacists</a>
                </div>

                <h2>Add New Pharmacist</h2>


                <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" class="pharmacist-form">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="employee_id">Employee ID *</label>
                        <input type="text" id="employee_id" name="employee_id" required 
                               value="<?php echo htmlspecialchars($_POST['employee_id'] ?? ''); ?>"
                               placeholder="e.g., PH003">
                    </div>

                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username" required 
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                               placeholder="Login username">
                    </div>

                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" required 
                               placeholder="Login password">
                        <small>Make sure to provide a secure password</small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn">Add Pharmacist</button>
                        <a href="manage_pharmacists.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>

        </section>
    </main>
</body>

</html>