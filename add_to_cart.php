<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';


if ($_POST && isset($_POST['medicine_id']) && isset($_POST['quantity'])) {
    $medicine_id = (int)$_POST['medicine_id'];
    $quantity = (int)$_POST['quantity'];

    $medicine = getMedicineById($pdo, $medicine_id);

    if ($medicine && $quantity > 0 && $quantity <= $medicine['quantity']) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $medicine_id) {
                $new_quantity = $item['quantity'] + $quantity;
                if ($new_quantity <= $medicine['quantity']) {
                    $item['quantity'] = $new_quantity;
                } else {
                    $item['quantity'] = $medicine['quantity'];
                }
                $found = true;
                break;
            }
        }

        // Add new item if not found
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $medicine_id,
                'quantity' => $quantity

            ];
        }

        $_SESSION['success_message'] = 'Item added to cart successfully!';
    } else {

        $_SESSION['error_message'] = 'Invalid item or quantity.';
    }
}


$redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: $redirect");
exit();
?>