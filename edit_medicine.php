<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requirePharmacist();

$medicine_id = (int)($_GET['id'] ?? 0);
$medicine = getMedicineById($pdo, $medicine_id);

if (!$medicine) {
    $_SESSION['error_message'] = 'Medicine not found.';
    header('Location: manage_medicines.php');
    exit();
}

$categories = getAllCategories($pdo);
$error = '';

if ($_POST) {
    $name = trim($_POST['name']);
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];
    $category_id = (int)$_POST['category_id'];
    $image = trim($_POST['image']) ?: '💊';
    $description = trim($_POST['description']);

    if ($name && $price > 0 && $quantity >= 0 && $category_id > 0) {
        if (updateMedicine($pdo, $medicine_id, $name, $price, $quantity, $category_id, $image, $description)) {
            $_SESSION['success_message'] = 'Medicine updated successfully!';
            header('Location: manage_medicines.php');
            exit();
        } else {
            $error = 'Failed to update medicine. Please try again.';
        }
    } else {
        $error = 'Please fill all required fields correctly.';
    }
} else {
    $_POST = $medicine;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Medicine - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>🏥 MediQuick</h1>
                    <p class="tagline">Edit Medicine</p>
                </div>
                <nav class="nav">
                    <a href="dashboard.php" class="nav-btn">Dashboard</a>
                    <a href="manage_medicines.php" class="nav-btn">Manage Medicines</a>
                    <a href="inventory.php" class="nav-btn">Inventory</a>
                    <a href="logout.php" class="nav-btn logout-btn">Logout</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="main">
        <section class="page">
            <div class="container">
                <div class="breadcrumb">
                    <a href="manage_medicines.php" class="back-btn">← Back to Manage Medicines</a>
                </div>

                <h2>Edit Medicine: <?php echo htmlspecialchars($medicine['name']); ?></h2>

                <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" class="medicine-form">
                    <div class="form-group">
                        <label for="name">Medicine Name *</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo htmlspecialchars($_POST['name']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" 
                                    <?php echo ($_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">Price ($) *</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required
                                   value="<?php echo htmlspecialchars($_POST['price']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="quantity">Quantity *</label>
                            <input type="number" id="quantity" name="quantity" min="0" required
                                   value="<?php echo htmlspecialchars($_POST['quantity']); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="image">Image/Icon</label>
                        <input type="text" id="image" name="image" 
                               placeholder="Enter emoji or image URL"
                               value="<?php echo htmlspecialchars($_POST['image']); ?>">
                        <small>Use emojis like 💊, 🩹, 🧴 or enter an image URL</small>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars($_POST['description']); ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn">Update Medicine</button>
                        <a href="manage_medicines.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </section>
    </main>
</body>
</html>