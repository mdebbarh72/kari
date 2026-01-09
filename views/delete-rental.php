<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Ycode\Kari\Controllers\RentalController;

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ../auth/login.php?error=not_authenticated');
    exit();
}

$user = unserialize($_SESSION['user']);

if (!isset($_POST['rental_id']) || !is_numeric($_POST['rental_id'])) {
    header('Location: my_rentals.php?error=invalid_data');
    exit();
}

$rentalId = intval($_POST['rental_id']);

try {
    $controller = new RentalController();
    $result = $controller->deleteRental($rentalId, $user->getId());
    
    if ($result['success']) {
        header('Location: my_rentals.php?success=rental_deleted');
    } else {
        header('Location: my_rentals.php?error=delete_failed&message=' . urlencode($result['message']));
    }
} catch (Exception $e) {
    header('Location: my_rentals.php?error=server_error&message=' . urlencode($e->getMessage()));
}

exit();
?>