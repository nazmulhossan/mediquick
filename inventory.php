<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requirePharmacist();

$filter = $_GET['filter'] ?? 'all';
$medicines = getAllMedicines($pdo);

if ($filter == 'low-stock') {
    $medicines = array_filter($medicines, function($medicine) {
        return $medicine['quantity'] <= 20 && $medicine['quantity'] > 0;
    });
} elseif ($filter == 'out-of-stock') {
    $medicines = array_filter($medicines, function($medicine) {
        return $medicine['quantity'] == 0;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory - MediQuick</title>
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
                    <a href="dashboard.php" class="nav-btn">Dashboard</a>
                    <a href="manage_medicines.php" class="nav-btn">Manage Medicines</a>
                    <a href="inventory.php" class="nav-btn active">Inventory</a>
                    <a href="logout.php" class="nav-btn logout-btn">Logout</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="main">
        <section class="page">
            <div class="container">
                <h2>Current Inventory</h2>

                <div class="inventory-filters">
                    <a href="inventory.php?filter=all" class="filter-btn <?php echo $filter == 'all' ? 'active' : ''; ?>">All Items</a>
                    <a href="inventory.php?filter=low-stock" class="filter-btn <?php echo $filter == 'low-stock' ? 'active' : ''; ?>">Low Stock</a>
                    <a href="inventory.php?filter=out-of-stock" class="filter-btn <?php echo $filter == 'out-of-stock' ? 'active' : ''; ?>">Out of Stock</a>
                </div>

                <div class="inventory-table">
                    <div class="table-header">
                        <div>Medicine</div>
                        <div>Category</div>
                        <div>Current Stock</div>
                        <div>Status</div>
                        <div>Actions</div>
                    </div>
                    <div class="table-body">
                        <?php foreach ($medicines as $medicine): ?>
                        <div class="table-row">
                            <div class="medicine-info">
                                <span class="product-icon"><?php echo htmlspecialchars($medicine['image'] ?? ''); ?></span>
                                <div>
                                    <strong><?php echo htmlspecialchars($medicine['name']); ?></strong>
                                    <br><small>$<?php echo number_format($medicine['price'], 2); ?></small>
                                </div>
                            </div>
                            <div><?php echo htmlspecialchars($medicine['category_name'] ?? 'N/A'); ?></div>
                            <div class="stock-quantity"><?php echo $medicine['quantity']; ?></div>
                            <div class="stock-status">
                                <?php if ($medicine['quantity'] <= 0): ?>
                                    <span class="status out-of-stock">Out of Stock</span>
                                <?php elseif ($medicine['quantity'] <= 20): ?>
                                    <span class="status low-stock">Low Stock</span>
                                <?php else: ?>
                                    <span class="status in-stock">In Stock</span>
                                <?php endif; ?>
                            </div>
                            <div class="actions">
                                <a href="edit_medicine.php?id=<?php echo $medicine['id']; ?>" class="btn btn-small">Edit</a>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <?php if (empty($medicines)): ?>
                        <div class="table-row">
                            <div colspan="5" class="no-data">No medicines found for the selected filter.</div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>