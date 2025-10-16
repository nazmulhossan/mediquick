<?php
// Get all categories
function getAllCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}

// Get category by ID
function getCategoryById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Get featured medicines (limit 6)
function getFeaturedMedicines($pdo) {
    $stmt = $pdo->query("SELECT m.*, c.name as category_name 
                        FROM medicines m 
                        LEFT JOIN categories c ON m.category_id = c.id 
                        WHERE m.quantity > 0 
                        ORDER BY RAND() 
                        LIMIT 6");
    return $stmt->fetchAll();
}

// Get medicines by category
function getMedicinesByCategory($pdo, $category_id) {
    $stmt = $pdo->prepare("SELECT m.*, c.name as category_name 
                          FROM medicines m 
                          LEFT JOIN categories c ON m.category_id = c.id 
                          WHERE m.category_id = ? 
                          ORDER BY m.name");
    $stmt->execute([$category_id]);
    return $stmt->fetchAll();
}

// Get medicine by ID
function getMedicineById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT m.*, c.name as category_name 
                          FROM medicines m 
                          LEFT JOIN categories c ON m.category_id = c.id 
                          WHERE m.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Search medicines
function searchMedicines($pdo, $query) {
    $searchTerm = "%$query%";
    $stmt = $pdo->prepare("SELECT m.*, c.name as category_name 
                          FROM medicines m 
                          LEFT JOIN categories c ON m.category_id = c.id 
                          WHERE m.name LIKE ? OR m.description LIKE ? 
                          ORDER BY m.name");
    $stmt->execute([$searchTerm, $searchTerm]);
    return $stmt->fetchAll();
}

// Authentication functions
function authenticatePharmacist($pdo, $username, $password) {
    $stmt = $pdo->prepare("SELECT * FROM pharmacists WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

function authenticateAdmin($pdo, $username, $password) {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

// Medicine management functions (Pharmacist)
function addMedicine($pdo, $name, $price, $quantity, $category_id, $image, $description) {
    $stmt = $pdo->prepare("INSERT INTO medicines (name, price, quantity, category_id, image, description) 
                          VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$name, $price, $quantity, $category_id, $image, $description]);
}

function updateMedicine($pdo, $id, $name, $price, $quantity, $category_id, $image, $description) {
    $stmt = $pdo->prepare("UPDATE medicines 
                          SET name = ?, price = ?, quantity = ?, category_id = ?, image = ?, description = ?, 
                              updated_at = CURRENT_TIMESTAMP 
                          WHERE id = ?");
    return $stmt->execute([$name, $price, $quantity, $category_id, $image, $description, $id]);
}

function deleteMedicine($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM medicines WHERE id = ?");
    return $stmt->execute([$id]);
}

function getAllMedicines($pdo) {
    $stmt = $pdo->query("SELECT m.*, c.name as category_name 
                        FROM medicines m 
                        LEFT JOIN categories c ON m.category_id = c.id 
                        ORDER BY m.name");
    return $stmt->fetchAll();
}

// Pharmacist management functions (Admin)
function addPharmacist($pdo, $username, $password, $name, $employee_id) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO pharmacists (username, password, name, employee_id) 
                          VALUES (?, ?, ?, ?)");
    return $stmt->execute([$username, $hashed_password, $name, $employee_id]);
}

function deletePharmacist($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM pharmacists WHERE id = ?");
    return $stmt->execute([$id]);
}

function getAllPharmacists($pdo) {
    $stmt = $pdo->query("SELECT id, username, name, employee_id, created_at FROM pharmacists ORDER BY name");
    return $stmt->fetchAll();
}

// Order functions
function createOrder($pdo, $customer_name, $customer_email, $customer_phone, $customer_address, $cart_items) {
    try {
        $pdo->beginTransaction();

        // Calculate total
        $total = 0;
        foreach ($cart_items as $item) {
            $medicine = getMedicineById($pdo, $item['id']);
            $total += $medicine['price'] * $item['quantity'];
        }

        // Create order
        $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount) 
                              VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$customer_name, $customer_email, $customer_phone, $customer_address, $total]);
        $order_id = $pdo->lastInsertId();

        // Add order items and update inventory
        foreach ($cart_items as $item) {
            $medicine = getMedicineById($pdo, $item['id']);

            // Add order item
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, medicine_id, quantity, price) 
                                  VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['id'], $item['quantity'], $medicine['price']]);

            // Update inventory
            $stmt = $pdo->prepare("UPDATE medicines SET quantity = quantity - ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['id']]);
        }

        $pdo->commit();
        return $order_id;
    } catch (Exception $e) {
        $pdo->rollback();
        return false;
    }
}

function getAllTransactions($pdo) {
    $stmt = $pdo->query("SELECT o.*, 
                               GROUP_CONCAT(CONCAT(m.name, ' x', oi.quantity) SEPARATOR ', ') as items
                        FROM orders o
                        LEFT JOIN order_items oi ON o.id = oi.order_id
                        LEFT JOIN medicines m ON oi.medicine_id = m.id
                        GROUP BY o.id
                        ORDER BY o.order_date DESC");
    return $stmt->fetchAll();
}

// Utility functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requirePharmacist() {
    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'pharmacist') {
        header('Location: login_selection.php');
        exit();
    }
}

function requireAdmin() {
    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
        header('Location: login_selection.php');
        exit();
    }
}

function getLowStockCount($pdo, $threshold = 20) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM medicines WHERE quantity <= ? AND quantity > 0");
    $stmt->execute([$threshold]);
    return $stmt->fetchColumn();
}

function getOutOfStockCount($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM medicines WHERE quantity = 0");
    return $stmt->fetchColumn();
}

// Customer authentication function
function authenticateCustomer($pdo, $username, $password) {
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

// Register new customer
function registerCustomer($pdo, $username, $password, $name, $email, $phone, $address) {
    // Check if username already exists
    $stmt = $pdo->prepare("SELECT id FROM customers WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        return false; // Username exists
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO customers (username, password, name, email, phone, address) 
                          VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$username, $hashed_password, $name, $email, $phone, $address]);
}

// Get customer order history
function getCustomerOrders($pdo, $customer_id) {
    $stmt = $pdo->prepare("SELECT o.*, 
                                 GROUP_CONCAT(CONCAT(m.name, ' x', oi.quantity) SEPARATOR ', ') as items
                          FROM orders o
                          LEFT JOIN order_items oi ON o.id = oi.order_id
                          LEFT JOIN medicines m ON oi.medicine_id = m.id
                          WHERE o.customer_id = ?
                          GROUP BY o.id
                          ORDER BY o.order_date DESC");
    $stmt->execute([$customer_id]);
    return $stmt->fetchAll();
}

// Update order status (for admin/pharmacist)
function updateOrderStatus($pdo, $order_id, $status) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $order_id]);
}

// Customer access control function
function requireCustomer() {
    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'customer') {
        header('Location: login_selection.php');
        exit();
    }
}

// Update the existing createOrder function to support customer accounts
function createOrderWithCustomer($pdo, $customer_name, $customer_email, $customer_phone, $customer_address, $cart_items, $customer_id = null) {
    try {
        $pdo->beginTransaction();

        // Calculate total
        $total = 0;
        foreach ($cart_items as $item) {
            $medicine = getMedicineById($pdo, $item['id']);
            $total += $medicine['price'] * $item['quantity'];
        }

        // Create order
        $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount, customer_id, status) 
                              VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$customer_name, $customer_email, $customer_phone, $customer_address, $total, $customer_id]);
        $order_id = $pdo->lastInsertId();

        // Add order items and update inventory
        foreach ($cart_items as $item) {
            $medicine = getMedicineById($pdo, $item['id']);

            // Add order item
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, medicine_id, quantity, price) 
                                  VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['id'], $item['quantity'], $medicine['price']]);

            // Update inventory
            $stmt = $pdo->prepare("UPDATE medicines SET quantity = quantity - ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['id']]);
        }

        $pdo->commit();
        return $order_id;
    } catch (Exception $e) {
        $pdo->rollback();
        return false;
    }
}
?>
