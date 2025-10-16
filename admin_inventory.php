<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requireAdmin();

$medicines = getAllMedicines($pdo);


$total_medicines = count($medicines);
$low_stock_count = 0;
$out_of_stock_count = 0;

foreach ($medicines as $medicine) {
    if ($medicine['quantity'] == 0) {
        $out_of_stock_count++;
    } elseif ($medicine['quantity'] <= 20) {
        $low_stock_count++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Inventory - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>🏥 MediQuick</h1>
                    <p class="tagline">Inventory Overview</p>
                </div>
                <nav class="nav">
                    <a href="admin_dashboard.php" class="nav-btn">Dashboard</a>
                    <a href="manage_pharmacists.php" class="nav-btn">Manage Pharmacists</a>
                    <a href="transactions.php" class="nav-btn">Transactions</a>
                    <a href="admin_inventory.php" class="nav-btn active">Inventory</a>
                    <a href="logout.php" class="nav-btn logout-btn">Logout</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="main">
        <section class="page">
            <div class="container">
                <h2>Inventory Overview</h2>


                
                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Total Items</h3>
                        <div class="stat-number"><?php echo $total_medicines; ?></div>
                    </div>
                    <div class="stat-card warning">
                        <h3>Low Stock</h3>
                        <div class="stat-number"><?php echo $low_stock_count; ?></div>
                        <small>≤20 units</small>
                    </div>
                    <div class="stat-card danger">
                        <h3>Out of Stock</h3>
                        <div class="stat-number"><?php echo $out_of_stock_count; ?></div>
                        <small>0 units</small>
                    </div>
                </div>

                <div class="admin-inventory-table">
                    <div class="table-header">
                        <div>Medicine</div>
                        <div>Category</div>
                        <div>Price</div>
                        <div>Stock</div>
                        <div>Status</div>
                    </div>
                    <?php if (empty($medicines)): ?>
                        <div class="no-data">
                            <p>No medicines found in inventory.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($medicines as $medicine): ?>
                        <div class="table-row">
                            <div class="medicine-info">
                                <div class="medicine-icon">
                                    📦
                                </div>
                                <div>
                                    <strong><?php echo htmlspecialchars($medicine['name']); ?></strong>
                                    <br><small><?php echo htmlspecialchars($medicine['description'] ?? ''); ?></small>
                                </div>
                            </div>
                            <div class="category-name">
                                <?php echo htmlspecialchars($medicine['category_name'] ?? 'Unknown'); ?>
                            </div>
                            <div class="price">
                                ৳<?php echo number_format($medicine['price'], 2); ?>
                            </div>
                            <div class="stock-info">
                                <span class="stock-number"><?php echo $medicine['quantity']; ?></span>
                                <?php if ($medicine['quantity'] == 0): ?>
                                    <span class="stock-status out-of-stock">Out of Stock</span>
                                <?php elseif ($medicine['quantity'] <= 20): ?>
                                    <span class="stock-status low-stock">Low Stock</span>
                                <?php else: ?>
                                    <span class="stock-status in-stock">In Stock</span>
                                <?php endif; ?>
                            </div>
                            <div class="status">
                                <?php if ($medicine['quantity'] == 0): ?>
                                    <span class="status-badge status-cancelled">Unavailable</span>
                                <?php elseif ($medicine['quantity'] <= 20): ?>
                                    <span class="status-badge status-pending">Low</span>
                                <?php else: ?>
                                    <span class="status-badge status-delivered">Available</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="dashboard-actions">
                    <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>