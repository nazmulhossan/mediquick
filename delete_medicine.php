<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requirePharmacist();

$medicine_id = (int)($_GET['id'] ?? 0);

if ($medicine_id > 0) {
    if (deleteMedicine($pdo, $medicine_id)) {
        $_SESSION['success_message'] = 'Medicine deleted successfully!';
    } else {
        $_SESSION['error_message'] = 'Failed to delete medicine.';
    }
}

header('Location: manage_medicines.php');
exit();
?>