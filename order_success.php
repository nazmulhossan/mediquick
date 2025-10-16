<?php
session_start();
require_once 'includes/config.php';

$order_id = (int)($_GET['order_id'] ?? 0);

if ($order_id) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
}

if (!$order) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - MediQuick</title>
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
                <div class="success-message">
                    <div class="success-icon">✅</div>
                    <h2>Order Placed Successfully!</h2>
                    <p>Thank you, <?php echo htmlspecialchars($order['customer_name']); ?>! Your order has been received.</p>

                    <div class="order-details">
                        <h3>Order Details</h3>
                        <div class="detail-item">
                            <strong>Order ID:</strong> #<?php echo $order['id']; ?>
                        </div>
                        <div class="detail-item">
                            <strong>Total Amount:</strong> $<?php echo number_format($order['total_amount'], 2); ?>
                        </div>
                        <div class="detail-item">
                            <strong>Delivery Address:</strong><br>
                            <?php echo nl2br(htmlspecialchars($order['customer_address'])); ?>
                        </div>
                        <div class="detail-item">
                            <strong>Order Date:</strong> <?php echo date('F j, Y 	 g:i A', strtotime($order['order_date'])); ?>
                        </div>
                    </div>

                    <p class="delivery-info">We'll deliver your medicines to the provided address. Thank you for choosing MediQuick!</p>

                    <a href="index.php" class="btn">Continue Shopping</a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>