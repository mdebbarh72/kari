<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Ycode\Kari\Controllers\RentalController;

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: /login.php');
    exit();
}

$user = unserialize($_SESSION['user']);

if (!isset($_POST['rental_id']) || !isset($_POST['new_status'])) {
    header('Location: my_rentals.php?error=invalid_data');
    exit();
}

$rentalId = intval($_POST['rental_id']);
$newStatus = $_POST['new_status'] === '1';

try {
    $controller = new RentalController();
    
    $rentalResult = $controller->getRentalById($rentalId, $user->getId());
    
    if (!$rentalResult['success']) {
        header('Location: my_rentals.php?error=' . urlencode($rentalResult['message']));
        exit();
    }
    
    $result = $controller->toggleRentalStatus($rentalId, $user->getId());
    
    if ($result['success']) {
        header('Location: my_rentals.php?success=rental_status_updated');
    } else {
        header('Location: my_rentals.php?error=' . urlencode($result['message']));
    }
} catch (Exception $e) {
    header('Location: my_rentals.php?error=server_error&message=' . urlencode($e->getMessage()));
}

exit();
?>