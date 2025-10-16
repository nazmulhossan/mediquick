<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$query = trim($_GET['query'] ?? '');
$medicines = [];

if ($query) {
    $medicines = searchMedicines($pdo, $query);
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - MediQuick</title>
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
                    <a href="index.php" class="nav-btn">Home</a>
                    <a href="categories.php" class="nav-btn">Categories</a>
                    <a href="cart.php" class="nav-btn cart-btn">
                        Cart <span class="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                    </a>
                </nav>
            </div>

            <div class="search-container">
                <form action="search.php" method="GET">
                    <input type="text" name="query" class="search-input" 
                           value="<?php echo htmlspecialchars($query); ?>"
                           placeholder="Search medicines, vitamins, and healthcare products..." required>
                    <button type="submit" class="search-btn">🔍</button>
                </form>
            </div>
        </div>
    </header>

    <main class="main">
        <section class="page">
            <div class="container">
                <?php if ($query): ?>
                <h2>Search Results for "<?php echo htmlspecialchars($query); ?>"</h2>
                <p class="search-info">Found <?php echo count($medicines); ?> result(s)</p>
                <?php else: ?>
                <h2>Search</h2>
                <p>Enter a search term to find medicines.</p>
                <?php endif; ?>

                <?php if (!empty($medicines)): ?>
                <div class="products-grid">
                    <?php foreach ($medicines as $medicine): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <span class="product-icon"><?php echo htmlspecialchars($medicine['image']); ?></span>
                        </div>
                        <div class="product-info">
                            <h4><?php echo htmlspecialchars($medicine['name']); ?></h4>
                            <p class="category-name"><?php echo htmlspecialchars($medicine['category_name']); ?></p>
                            <p class="description"><?php echo htmlspecialchars($medicine['description']); ?></p>
                            <p class="price">$<?php echo number_format($medicine['price'], 2); ?></p>
                            <p class="stock">Stock: <?php echo $medicine['quantity']; ?></p>

                            <?php if ($medicine['quantity'] > 0): ?>
                            <form action="add_to_cart.php" method="POST" class="add-to-cart-form">
                                <input type="hidden" name="medicine_id" value="<?php echo $medicine['id']; ?>">
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo $medicine['quantity']; ?>" class="quantity-input">
                                <button type="submit" class="btn">Add to Cart</button>
                            </form>
                            <?php else: ?>
                            <button class="btn btn-disabled" disabled>Out of Stock</button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php elseif ($query): ?>

                <div class="no-results">
                    <p>No medicines found matching your search.</p>
                    <a href="categories.php" class="btn">Browse Categories</a>
                </div>
                <?php endif; ?>

                
            </div>
        </section>
    </main>
</body>
</html>