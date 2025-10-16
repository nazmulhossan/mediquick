<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requirePharmacist();

$total_medicines = $pdo->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
$low_stock_count = getLowStockCount($pdo);
$out_of_stock_count = getOutOfStockCount($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacist Dashboard - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>🏥 MediQuick</h1>
                    <p class="tagline">Pharmacist Dashboard</p>
                </div>
                <nav class="nav">
                    <a href="dashboard.php" class="nav-btn active">Dashboard</a>
                    <a href="manage_medicines.php" class="nav-btn">Manage Medicines</a>
                    <a href="inventory.php" class="nav-btn">Inventory</a>
                    <a href="logout.php" class="nav-btn logout-btn">Logout</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="main">
        <section class="page">
            <div class="container">
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h2>

                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Total Medicines</h3>
                        <div class="stat-number"><?php echo $total_medicines; ?></div>
                    </div>
                    <div class="stat-card warning">
                        <h3>Low Stock Items</h3>
                        <div class="stat-number"><?php echo $low_stock_count; ?></div>
                        <small>(≤ 20 units)</small>
                    </div>
                    <div class="stat-card danger">
                        <h3>Out of Stock</h3>
                        <div class="stat-number"><?php echo $out_of_stock_count; ?></div>
                    </div>
                </div>

                <div class="dashboard-actions">
                    <a href="manage_medicines.php" class="btn">Manage Medicines</a>
                    <a href="add_medicine.php" class="btn">Add New Medicine</a>
                    <a href="inventory.php" class="btn">View Inventory</a>
                </div>

                <?php if ($low_stock_count > 0): ?>
                <div class="alert warning">
                    <h4>⚠️ Low Stock Alert</h4>
                    <p><?php echo $low_stock_count; ?> medicine(s) are running low on stock. Please restock soon.</p>
                    <a href="inventory.php?filter=low-stock" class="btn btn-small">View Low Stock Items</a>
                </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>