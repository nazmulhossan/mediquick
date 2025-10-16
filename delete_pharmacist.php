<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requireAdmin();

$pharmacist_id = (int)($_GET['id'] ?? 0);

if ($pharmacist_id > 0) {
    if (deletePharmacist($pdo, $pharmacist_id)) {
        $_SESSION['success_message'] = 'Pharmacist removed successfully!';
    } else {
        $_SESSION['error_message'] = 'Failed to remove pharmacist.';
    }
}

header('Location: manage_pharmacists.php');
exit();
?>