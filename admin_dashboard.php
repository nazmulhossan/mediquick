<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requireAdmin();

$total_pharmacists = $pdo->query("SELECT COUNT(*) FROM pharmacists")->fetchColumn();
$total_medicines = $pdo->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
$total_transactions = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders")->fetchColumn() ?: 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>🏥 MediQuick</h1>
                    <p class="tagline">Admin Dashboard</p>
                </div>
                <nav class="nav">
                    <a href="admin_dashboard.php" class="nav-btn active">Dashboard</a>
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
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h2>

                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Total Pharmacists</h3>
                        <div class="stat-number"><?php echo $total_pharmacists; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Medicines</h3>
                        <div class="stat-number"><?php echo $total_medicines; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Orders</h3>
                        <div class="stat-number"><?php echo $total_transactions; ?></div>
                    </div>
                    <div class="stat-card success">
                        <h3>Total Revenue</h3>
                        <div class="stat-number">$<?php echo number_format($total_revenue, 2); ?></div>
                    </div>
                </div>

                <div class="dashboard-actions">
                    <a href="manage_pharmacists.php" class="btn">Manage Pharmacists</a>
                    <a href="add_pharmacist.php" class="btn">Add New Pharmacist</a>
                    <a href="transactions.php" class="btn">View All Transactions</a>
                    <a href="admin_inventory.php" class="btn">View Inventory</a>
                </div>

                <div class="recent-activity">
                    <h3>Recent Transactions</h3>
                    <div class="activity-list">
                        <?php
                        $recent_orders = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC LIMIT 5")->fetchAll();
                        foreach ($recent_orders as $order):
                        ?>
                        <div class="activity-item">
                            <div class="activity-info">
                                <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>
                                <span>Order #<?php echo $order['id']; ?></span>
                            </div>
                            <div class="activity-amount">
                                $<?php echo number_format($order['total_amount'], 2); ?>
                            </div>
                            <div class="activity-date">
                                <?php echo date('M j, Y', strtotime($order['order_date'])); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="transactions.php" class="btn btn-small">View All Transactions</a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>