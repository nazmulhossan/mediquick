<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requireCustomer();

$customer_id = $_SESSION['user_id'];
$recent_orders = getCustomerOrders($pdo, $customer_id);
$total_orders = count($recent_orders);
$total_spent = 0;
$pending_orders = 0;

foreach ($recent_orders as $order) {
    $total_spent += $order['total_amount'];
    if ($order['status'] == 'pending' || $order['status'] == 'processing') {
        $pending_orders++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1><a href="index.php">🏥 MediQuick</a></h1>
                    <p class="tagline">Customer Dashboard</p>
                </div>
                <nav class="nav">
                    <a href="index.php" class="nav-btn">Shop</a>
                    <a href="customer_dashboard.php" class="nav-btn active">Dashboard</a>
                    <a href="customer_orders.php" class="nav-btn">My Orders</a>
                    <a href="cart.php" class="nav-btn cart-btn">
                        Cart <span class="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                    </a>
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
                        <h3>Total Orders</h3>
                        <div class="stat-number"><?php echo $total_orders; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Spent</h3>
                        <div class="stat-number">৳<?php echo number_format($total_spent, 2); ?></div>
                    </div>
                    <div class="stat-card warning">
                        <h3>Pending Orders</h3>
                        <div class="stat-number"><?php echo $pending_orders; ?></div>
                    </div>
                </div>

                <div class="dashboard-actions">
                    <a href="index.php" class="btn">Continue Shopping</a>
                    <a href="customer_orders.php" class="btn">View All Orders</a>
                    <a href="cart.php" class="btn">View Cart</a>
                </div>

                <div class="recent-orders">
                    <h3>Recent Orders</h3>
                    <?php if (empty($recent_orders)): ?>
                        <p>No orders yet. <a href="index.php">Start shopping</a> to place your first order!</p>
                    <?php else: ?>
                        <div class="orders-list">
                            <?php foreach (array_slice($recent_orders, 0, 5) as $order): ?>
                            <div class="order-item">
                                <div class="order-info">
                                    <strong>Order #<?php echo $order['id']; ?></strong>
                                    <span class="order-date"><?php echo date('M j, Y', strtotime($order['order_date'])); ?></span>
                                </div>
                                <div class="order-items">
                                    <?php echo htmlspecialchars($order['items']); ?>
                                </div>
                                <div class="order-status">
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </div>
                                <div class="order-amount">
                                    ৳<?php echo number_format($order['total_amount'], 2); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if ($total_orders > 5): ?>
                        <a href="customer_orders.php" class="btn btn-small">View All Orders</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
</body>
</html>