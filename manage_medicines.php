<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requirePharmacist();

$medicines = getAllMedicines($pdo);
$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Medicines - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>🏥 MediQuick</h1>
                    <p class="tagline">Manage Medicines</p>
                </div>
                <nav class="nav">
                    <a href="dashboard.php" class="nav-btn">Dashboard</a>
                    <a href="manage_medicines.php" class="nav-btn active">Manage Medicines</a>
                    <a href="inventory.php" class="nav-btn">Inventory</a>
                    <a href="logout.php" class="nav-btn logout-btn">Logout</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="main">
        <section class="page">
            <div class="container">
                <div class="page-header">
                    <h2>Manage Medicines</h2>
                    <a href="add_medicine.php" class="btn">Add New Medicine</a>
                </div>

                <?php if ($success_message): ?>
                <div class="alert success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                <div class="alert error"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <div class="medicines-table">
                    <div class="table-header">
                        <div>Medicine</div>
                        <div>Category</div>
                        <div>Price</div>
                        <div>Stock</div>
                        <div>Actions</div>
                    </div>
                    <div class="table-body">
                        <?php foreach ($medicines as $medicine): ?>
                        <div class="table-row">
                            <div class="medicine-info">
                                <span class="product-icon"><?php echo htmlspecialchars($medicine['image'] ?? ''); ?></span>
                                <div>
                                    <strong><?php echo htmlspecialchars($medicine['name']); ?></strong>
                                    <br><small><?php echo htmlspecialchars($medicine['description']); ?></small>
                                </div>
                            </div>
                            
                            <div><?php echo htmlspecialchars($medicine['category_name'] ?? 'N/A'); ?></div>
                            <div>$<?php echo number_format($medicine['price'], 2); ?></div>
                            <div class="stock-info">
                                <span class="stock-number"><?php echo $medicine['quantity']; ?></span>
                                <?php if ($medicine['quantity'] <= 0): ?>
                                    <span class="stock-status out-of-stock">Out of Stock</span>
                                <?php elseif ($medicine['quantity'] <= 20): ?>
                                    <span class="stock-status low-stock">Low Stock</span>
                                <?php endif; ?>
                            </div>
                            <div class="actions">
                                <a href="edit_medicine.php?id=<?php echo $medicine['id']; ?>" class="btn btn-small">Edit</a>
                                <a href="delete_medicine.php?id=<?php echo $medicine['id']; ?>" 
                                   class="btn btn-danger btn-small" 
                                   onclick="return confirm('Are you sure you want to delete this medicine?')">Delete</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>