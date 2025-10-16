<?php
session_start();

if ($_POST && isset($_POST['medicine_id']) && isset($_POST['quantity'])) {
    $medicine_id = (int)$_POST['medicine_id'];
    $quantity = (int)$_POST['quantity'];

    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => &$item) {
            if ($item['id'] == $medicine_id) {
                if ($quantity <= 0) {
                    unset($_SESSION['cart'][$key]);
                } else {
                    $item['quantity'] = $quantity;
                }
                break;
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}

header('Location: cart.php');
exit();
?>