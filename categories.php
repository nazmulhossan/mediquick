<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$categories = getAllCategories($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - MediQuick</title>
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
                    <a href="categories.php" class="nav-btn active">Categories</a>
                    <a href="cart.php" class="nav-btn cart-btn">
                        Cart <span class="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                    </a>
                </nav>
            </div>

            <div class="search-container">
                <form action="search.php" method="GET">
                    <input type="text" name="query" class="search-input" placeholder="Search medicines, vitamins, and healthcare products..." required>
                    <button type="submit" class="search-btn">🔍</button>
                </form>
            </div>
        </div>
    </header>

    <main class="main">
        <section class="page">
            <div class="container">
                <h2>All Categories</h2>

                <div class="category-grid">
                    <?php foreach ($categories as $category): ?>
                    <div class="category-card">
                        <h4><?php echo htmlspecialchars($category['name']); ?></h4>
                        <p><?php echo htmlspecialchars($category['description']); ?></p>
                        <a href="category.php?id=<?php echo $category['id']; ?>" class="btn">View Products</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>
</body>
</html>