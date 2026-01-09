<?php

require_once __DIR__ . '/../vendor/autoload.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_log('=== RENTAL SUBMIT STARTED ===');
error_log('POST data: ' . print_r($_POST, true));
error_log('FILES data: ' . print_r($_FILES, true));
error_log('Session user: ' . (isset($_SESSION['user']) ? 'Set' : 'Not set'));

use Ycode\Kari\Controllers\RentalController;
use Ycode\Kari\Model\Rental;
use Ycode\Kari\Model\Image; 
use Ycode\Kari\Repositories\ImageRepository;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit();
    }
    
    $user = unserialize($_SESSION['user']);
    $hostId = $user->getId();
    
    $requiredFields = ['title', 'description', 'address', 'city', 'price', 'max_guests'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            header('Location: my_rentals.php?error=missing_field&field=' . $field);
            exit();
        }
    }
    
    
    $rental = new Rental(
        $hostId, 
        trim($_POST['title']), 
        trim($_POST['city']), 
        floatval($_POST['price']), 
        intval($_POST['max_guests']),
        null,
        trim($_POST['description']), 
        trim($_POST['address']), 
        isset($_POST['amenities']) && is_array($_POST['amenities']) ? $_POST['amenities'] : []
    );
    
    
    $controller = new RentalController();
    $result = $controller->createRental($rental);
    
    if ($result['success']) {
        $newRentalId = $result['rental_id'];

        
        if (!empty($_FILES['images']) && is_array($_FILES['images']['tmp_name'])) {
            processImages($newRentalId);
        }

        header('Location: my_rentals.php?success=rental_created');
    } else {
        header('Location: my_rentals.php?error=rental_failed&message=' . urlencode($result['message']));
    }
    
} catch (Exception $e) {
    error_log('Rental submission error: ' . $e->getMessage());
    header('Location: my_rentals.php?error=server_error&message=' . urlencode($e->getMessage()));
}
exit();

function processImages(int $rentalId): void {
    $imageRepo = new ImageRepository();
    $uploadDir = __DIR__ . '/../uploads/rentals/';
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        if ($_FILES['images']['error'][$key] !== UPLOAD_ERR_OK) continue;

        $mimeType = $_FILES['images']['type'][$key];
        if (!in_array($mimeType, $allowedTypes)) continue;

        $originalName = $_FILES['images']['name'][$key];
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $storedName = bin2hex(random_bytes(16)) . '.' . $extension;
        $targetPath = $uploadDir . $storedName;

        if (move_uploaded_file($tmpName, $targetPath)) {
            
            list($width, $height) = getimagesize($targetPath);
            $fileSize = $_FILES['images']['size'][$key];

            
            $image = new Image(
                'rental',           
                $rentalId,          
                $originalName,      
                $storedName,        
                'uploads/rentals/' . $storedName, 
                $fileSize,
                $mimeType,
                $width,
                $height
            );

            
            if ($key === 0) {
                $image->setIsPrimary(true);
            }

            $imageRepo->save($image);
        }
    }
}