<?php
session_start();

$medicine_id = (int)($_POST['medicine_id'] ?? 0);


if ($medicine_id && isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $medicine_id) {
            unset($_SESSION['cart'][$key]);
            break;
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

header('Location: cart.php');
exit();
?>