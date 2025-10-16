<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}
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


$customer_name = '';
$customer_email = '';
$customer_phone = '';
$customer_address = '';

if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'customer') {
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $customer = $stmt->fetch();

    if ($customer) {
        $customer_name = $customer['name'];
        $customer_email = $customer['email'];
        $customer_phone = $customer['phone'];
        $customer_address = $customer['address'];
    }
}


if ($_POST) {
    $customer_name = trim($_POST['name']);
    $customer_email = trim($_POST['email']);
    $customer_phone = trim($_POST['phone']);
    $customer_address = trim($_POST['address']);

    if ($customer_name && $customer_phone && $customer_address) {
        $customer_id = null;
        if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'customer') {
            $customer_id = $_SESSION['user_id'];
        }

        if (function_exists('createOrderWithCustomer')) {
            $order_id = createOrderWithCustomer($pdo, $customer_name, $customer_email, $customer_phone, $customer_address, $_SESSION['cart'], $customer_id);
        } else {
            try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount, customer_id, status) 
                                      VALUES (?, ?, ?, ?, ?, ?, 'pending')");
                $stmt->execute([$customer_name, $customer_email, $customer_phone, $customer_address, $total, $customer_id]);
                $order_id = $pdo->lastInsertId();

                foreach ($_SESSION['cart'] as $item) {
                    $medicine = getMedicineById($pdo, $item['id']);
                    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, medicine_id, quantity, price) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$order_id, $item['id'], $item['quantity'], $medicine['price']]);
                    $stmt = $pdo->prepare("UPDATE medicines SET quantity = quantity - ? WHERE id = ?");
                    $stmt->execute([$item['quantity'], $item['id']]);
                }
                $pdo->commit();
            } catch (Exception $e) {
                $pdo->rollback();
                $order_id = false;
            }
        }

        if ($order_id) {
            unset($_SESSION['cart']);
            header("Location: order_success.php?order_id=$order_id");
            exit();
        } else {
            $error = 'Failed to place order. Please try again.';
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
    <title>Checkout - MediQuick</title>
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
                <div class="breadcrumb">
                    <a href="cart.php" class="back-btn">← Back to Cart</a>
                </div>

                <h2>Checkout</h2>

                <?php if (isset($error)): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'customer'): ?>
                <div class="alert success">
                    <strong>Logged in as:</strong> <?php echo htmlspecialchars($_SESSION['user_name']); ?> 
                    - Your order will be saved to your account for tracking.
                </div>
                <?php else: ?>
                <div class="alert info">
                    Want to track this order? <a href="login_selection.php">Login</a> or <a href="customer_register.php">create an account</a> first.
                </div>
                <?php endif; ?>

                <div class="checkout-content">
                    <div class="checkout-form">
                        <h3>Delivery Information</h3>
                        <form method="POST">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required 
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? $customer_name); ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? $customer_email); ?>">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone *</label>
                                <input type="tel" id="phone" name="phone" required 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? $customer_phone); ?>">
                            </div>
                            <div class="form-group">
                                <label for="address">Delivery Address *</label>
                                <textarea id="address" name="address" rows="3" required><?php echo htmlspecialchars($_POST['address'] ?? $customer_address); ?></textarea>
                            </div>
                            <button type="submit" class="btn checkout-submit-btn">Place Order (৳<?php echo number_format($total, 2); ?>)</button>
                        </form>
                    </div>

                    <div class="order-summary">
                        <h3>Order Summary</h3>
                        <div class="checkout-items">
                            <?php foreach ($cart_items as $item): ?>
                            <div class="checkout-item">
                                <div class="item-info">
                                    <div class="item-placeholder"></div>
                                    <div>
                                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                        <br><small>Qty: <?php echo $item['cart_quantity']; ?> × ৳<?php echo number_format($item['price'], 2); ?></small>
                                    </div>
                                </div>
                                <div class="item-total">
                                    ৳<?php echo number_format($item['subtotal'], 2); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="checkout-total">
                            <strong>Total: ৳<?php echo number_format($total, 2); ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>