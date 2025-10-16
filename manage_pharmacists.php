<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requireAdmin();

$pharmacists = getAllPharmacists($pdo);
$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pharmacists - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>🏥 MediQuick</h1>
                    <p class="tagline">Manage Pharmacists</p>
                </div>
                <nav class="nav">
                    <a href="admin_dashboard.php" class="nav-btn">Dashboard</a>
                    <a href="manage_pharmacists.php" class="nav-btn active">Manage Pharmacists</a>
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
                <div class="page-header">
                    <h2>Manage Pharmacists</h2>
                    <a href="add_pharmacist.php" class="btn">Add New Pharmacist</a>
                </div>

                <?php if ($success_message): ?>
                <div class="alert success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                <div class="alert error"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <div class="pharmacists-table">
                    <div class="table-header">
                        <div>Name</div>
                        <div>Username</div>
                        <div>Employee ID</div>
                        <div>Joined</div>
                        <div>Actions</div>
                    </div>
                    <div class="table-body">
                        <?php foreach ($pharmacists as $pharmacist): ?>
                        <div class="table-row">
                            <div>
                                <strong><?php echo htmlspecialchars($pharmacist['name']); ?></strong>
                            </div>
                            <div><?php echo htmlspecialchars($pharmacist['username']); ?></div>
                            <div><?php echo htmlspecialchars($pharmacist['employee_id']); ?></div>
                            <div><?php echo date('M j, Y', strtotime($pharmacist['created_at'])); ?></div>
                            <div class="actions">
                                <a href="delete_pharmacist.php?id=<?php echo $pharmacist['id']; ?>" 
                                   class="btn btn-danger btn-small" 
                                   onclick="return confirm('Are you sure you want to remove this pharmacist? This action cannot be undone.')">Remove</a>
                            </div>
                        </div>

                        <?php endforeach; ?>

                        <?php if (empty($pharmacists)): ?>
                        <div class="table-row">
                            <div colspan="5" class="no-data">No pharmacists found.</div>
                        </div>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>