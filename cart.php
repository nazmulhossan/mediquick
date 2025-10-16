<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    $cart_items = [];
    $total = 0;
} else {
    $cart_items = [];
    $total = 0;

    foreach ($_SESSION['cart'] as $cart_item) {
        $medicine = getMedicineById($pdo, $cart_item['id']);
        if ($medicine) {
            $medicine['cart_quantity'] = $cart_item['quantity'];
            $medicine['subtotal'] = $medicine['price'] * $cart_item['quantity'];
            $total += $medicine['subtotal'];
            $cart_items[] = $medicine;
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1><a href="index.php">🏥 MediQuick</a></h1>
                </div>
                <nav class="nav">
                    <?php if (!isset($_SESSION['user_type'])): ?>
                        <a href="index.php" class="nav-btn">Home</a>
                        <a href="categories.php" class="nav-btn">Categories</a>
                        <a href="cart.php" class="nav-btn cart-btn active">
                            Cart <span class="cart-count"><?php echo count($cart_items); ?></span>
                        </a>
                        <a href="login_selection.php" class="nav-btn">Login</a>
                    <?php elseif ($_SESSION['user_type'] == 'customer'): ?>
                        <a href="index.php" class="nav-btn">Shop</a>
                        <a href="categories.php" class="nav-btn">Categories</a>
                        <a href="customer_dashboard.php" class="nav-btn">Dashboard</a>
                        <a href="customer_orders.php" class="nav-btn">My Orders</a>
                        <a href="cart.php" class="nav-btn cart-btn active">
                            Cart <span class="cart-count"><?php echo count($cart_items); ?></span>
                        </a>
                        <a href="logout.php" class="nav-btn logout-btn">Logout</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <main class="main">
        <section class="page">
            <div class="container">
                <h2>Your Shopping Cart</h2>

                <?php if (empty($cart_items)): ?>
                    <div class="empty-cart">
                        <h3>Your cart is empty</h3>
                        <p>Add some medicines to get started!</p>
                        <a href="index.php" class="btn">Continue Shopping</a>
                    </div>
                <?php else: ?>
                    <div class="cart-content">
                        <div class="cart-items">
                            <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item">
                                <div class="item-image">
                                    <div class="medicine-placeholder"></div>
                                </div>
                                <div class="item-details">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <p class="item-price">৳<?php echo number_format($item['price'], 2); ?> each</p>
                                    <p class="item-description"><?php echo htmlspecialchars($item['description']); ?></p>

                                    <form method="POST" action="update_cart.php" class="quantity-form">
                                        <input type="hidden" name="medicine_id" value="<?php echo $item['id']; ?>">
                                        <label>Quantity:</label>
                                        <input type="number" name="quantity" value="<?php echo $item['cart_quantity']; ?>" 
                                               min="1" max="<?php echo $item['quantity']; ?>" class="quantity-input">
                                        <button type="submit" class="btn btn-small">Update</button>
                                    </form>

                                    <form method="POST" action="remove_from_cart.php" style="display: inline;">
                                        <input type="hidden" name="medicine_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-small">Remove</button>
                                    </form>
                                </div>
                                <div class="item-total">
                                    ৳<?php echo number_format($item['subtotal'], 2); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="cart-summary">
                            <h3>Order Summary</h3>
                            <div class="summary-item">
                                <span>Subtotal:</span>
                                <span>৳<?php echo number_format($total, 2); ?></span>
                            </div>
                            <div class="summary-item total">
                                <span>Total:</span>
                                <span>৳<?php echo number_format($total, 2); ?></span>
                            </div>
                            <a href="checkout.php" class="btn checkout-btn">Proceed to Checkout</a>
                        </div>

                    </div>

                <?php endif; ?>
                
            </div>
        </section>
    </main>
</body>
</html>