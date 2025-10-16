<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediQuick - Your Trusted Online Pharmacy</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1><a href="index.php">🏥 MediQuick</a></h1>
                    <p class="tagline">Your Trusted Online Pharmacy</p>
                </div>
                <nav class="nav">
                    <?php if (!isset($_SESSION['user_type'])): ?>
                        <a href="index.php" class="nav-btn active">Home</a>
                        <a href="categories.php" class="nav-btn">Categories</a>
                        <a href="cart.php" class="nav-btn cart-btn">
                            Cart <span class="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                        </a>
                        <a href="login_selection.php" class="nav-btn">Login</a>
                    <?php elseif ($_SESSION['user_type'] == 'customer'): ?>
                        <a href="index.php" class="nav-btn active">Shop</a>
                        <a href="categories.php" class="nav-btn">Categories</a>
                        <a href="customer_dashboard.php" class="nav-btn">Dashboard</a>
                        <a href="customer_orders.php" class="nav-btn">My Orders</a>
                        <a href="cart.php" class="nav-btn cart-btn">
                            Cart <span class="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                        </a>
                        <a href="logout.php" class="nav-btn logout-btn">Logout</a>
                    <?php elseif ($_SESSION['user_type'] == 'pharmacist'): ?>
                        <a href="dashboard.php" class="nav-btn">Dashboard</a>
                        <a href="manage_medicines.php" class="nav-btn">Manage Medicines</a>
                        <a href="inventory.php" class="nav-btn">Inventory</a>
                        <a href="logout.php" class="nav-btn logout-btn">Logout</a>
                    <?php elseif ($_SESSION['user_type'] == 'admin'): ?>
                        <a href="admin_dashboard.php" class="nav-btn">Dashboard</a>
                        <a href="manage_pharmacists.php" class="nav-btn">Manage Pharmacists</a>
                        <a href="transactions.php" class="nav-btn">Transactions</a>
                        <a href="admin_inventory.php" class="nav-btn">Inventory</a>
                        <a href="logout.php" class="nav-btn logout-btn">Logout</a>
                    <?php endif; ?>
                </nav>
            </div>

            <?php if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] == 'customer'): ?>
            <div class="search-container">
                <form action="search.php" method="GET">
                    <input type="text" name="query" class="search-input" 
                           placeholder="Search medicines, vitamins, and healthcare products..." required>
                    <button type="submit" class="search-btn">🔍</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </header>

    <main class="main">
        <section class="page">
            <div class="container">
                <div class="hero">
                    <h2>Your Health, Our Priority</h2>
                    <p>Quality medicines and healthcare products delivered to your doorstep</p>
                </div>

                
                <section class="featured-products">
                    <h3>Featured Products</h3>
                    <div class="products-grid">
                        <?php
                        $featured_medicines = getFeaturedMedicines($pdo);
                        foreach ($featured_medicines as $medicine):
                        ?>
                        <div class="product-card">
                            <div class="product-image">
                                <div class="medicine-placeholder"></div>
                            </div>
                            <div class="product-info">
                                <h4><?php echo htmlspecialchars($medicine['name']); ?></h4>
                                <p class="description"><?php echo htmlspecialchars($medicine['description']); ?></p>
                                <p class="price">৳<?php echo number_format($medicine['price'], 2); ?></p>
                                <p class="stock">Stock: <?php echo $medicine['quantity']; ?></p>

                                <?php if ($medicine['quantity'] > 0): ?>
                                <form action="add_to_cart.php" method="POST" class="add-to-cart-form">
                                    <input type="hidden" name="medicine_id" value="<?php echo $medicine['id']; ?>">
                                    <input type="number" name="quantity" 
                                           value="1" min="1" max="<?php echo $medicine['quantity']; ?>" 
                                           class="quantity-input">
                                    <button type="submit" class="btn">Add to Cart</button>
                                </form>
                                <?php else: ?>
                                <button class="btn btn-disabled" disabled>Out of Stock</button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="categories">
                    <h3>Shop by Categories</h3>
                    <div class="category-grid">
                        <?php
                        $categories = getAllCategories($pdo);
                        foreach ($categories as $category):
                        ?>
                        <div class="category-card">
                            <h4><?php echo htmlspecialchars($category['name']); ?></h4>
                            <p><?php echo htmlspecialchars($category['description']); ?></p>
                            <a href="category.php?id=<?php echo $category['id']; ?>" class="btn">View Products</a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>MediQuick</h4>
                    <p>Your trusted online pharmacy</p>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: info@mediquick.com</p>
                    <p>Phone: 1-800-MEDIQUICK</p>
                </div>
                <div class="footer-section staff-login">
                    <h4>Account Access</h4>
                    <?php if (!isset($_SESSION['user_type'])): ?>
                        <a href="login_selection.php" class="footer-login-btn">Login / Register</a>
                    <?php else: ?>
                        <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 MediQuick. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>