<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requireCustomer();

$customer_id = $_SESSION['user_id'];
$orders = getCustomerOrders($pdo, $customer_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1><a href="index.php">🏥 MediQuick</a></h1>
                    <p class="tagline">My Orders</p>
                </div>
                <nav class="nav">
                    <a href="index.php" class="nav-btn">Shop</a>
                    <a href="customer_dashboard.php" class="nav-btn">Dashboard</a>
                    <a href="customer_orders.php" class="nav-btn active">My Orders</a>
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
                <h2>My Order History</h2>

                <?php if (empty($orders)): ?>
                    <div class="no-orders">
                        <p>You haven't placed any orders yet.</p>
                        <a href="index.php" class="btn">Start Shopping</a>
                    </div>
                <?php else: ?>
                    <div class="orders-table">
                        <div class="table-header">
                            <div>Order Details</div>
                            <div>Items</div>
                            <div>Status</div>
                            <div>Total</div>
                            <div>Date</div>
                        </div>
                        <div class="table-body">
                            <?php foreach ($orders as $order): ?>
                            <div class="table-row">
                                <div class="order-details">
                                    <strong>Order #<?php echo $order['id']; ?></strong>
                                    <br><small>Delivery to: <?php echo htmlspecialchars($order['customer_address']); ?></small>
                                </div>
                                <div class="order-items">
                                    <?php echo htmlspecialchars($order['items'] ?: 'No items'); ?>
                                </div>
                                <div class="order-status-cell">
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                    <?php if ($order['status'] == 'pending'): ?>
                                        <br><small>Being prepared</small>
                                    <?php elseif ($order['status'] == 'processing'): ?>
                                        <br><small>Getting ready</small>
                                    <?php elseif ($order['status'] == 'shipped'): ?>
                                        <br><small>On the way</small>
                                    <?php elseif ($order['status'] == 'delivered'): ?>
                                        <br><small>Completed</small>
                                    <?php endif; ?>
                                </div>
                                <div class="order-total">
                                    ৳<?php echo number_format($order['total_amount'], 2); ?>
                                </div>
                                <div class="order-date">
                                    <?php echo date('M j, Y', strtotime($order['order_date'])); ?>
                                    <br><small><?php echo date('g:i A', strtotime($order['order_date'])); ?></small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>