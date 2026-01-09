<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Ycode\Kari\Controllers\RentalController;
use Ycode\Kari\Model\Rental;
use Ycode\Kari\Model\Image;
use Ycode\Kari\Repositories\ImageRepository;

session_start();

try {
    
    if (!isset($_SESSION['user'])) {
        header('Location: /login.php');
        exit();
    }
    
    $user = unserialize($_SESSION['user']);
    
    
    if (!isset($_POST['rental_id']) || !isset($_POST['host_id'])) {
        header('Location: my_rentals.php?error=missing_field');
        exit();
    }
    
    $rentalId = intval($_POST['rental_id']);
    $hostId = intval($_POST['host_id']);
    
    
    if ($user->getId() !== $hostId) {
        header('Location: my_rentals.php?error=not_authorized');
        exit();
    }
    
    
    $controller = new RentalController();
    $existingResult = $controller->getRentalById($rentalId, $hostId);
    
    if (!$existingResult['success']) {
        header('Location: my_rentals.php?error=rental_failed&message=' . urlencode($existingResult['message']));
        exit();
    }
    
    $existingRental = $existingResult['rental'];
    
    
    $title = trim($_POST['title'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $maxGuests = intval($_POST['max_guests'] ?? 0);
    $description = !empty(trim($_POST['description'] ?? '')) ? trim($_POST['description']) : null;
    $address = !empty(trim($_POST['address'] ?? '')) ? trim($_POST['address']) : null;
    $amenities = isset($_POST['amenities']) && is_array($_POST['amenities']) ? $_POST['amenities'] : null;
    
    
    if (empty($title) || empty($city) || $price <= 0 || $maxGuests <= 0) {
        header('Location: my_rentals.php?error=missing_field');
        exit();
    }
    
    
    $updatedRental = new Rental(
        $hostId,
        $title,
        $city,
        $price,
        $maxGuests,
        $rentalId,
        $description,
        $address,
        $existingRental->getImages(), 
        $amenities,
        $existingRental->getIsActive(),
        $existingRental->getAverageRating(),
        $existingRental->getTotalReviews(),
        $existingRental->getCreatedAt(),
        null, 
        $existingRental->getDeletedAt()
    );
    
    
    $result = $controller->updateRental($updatedRental);
    
    if ($result['success']) {
        
        if (!empty($_FILES['new_images']) && is_array($_FILES['new_images']['tmp_name'])) {
            processNewImages($rentalId);
        }
        
        header('Location: my_rentals.php?success=rental_updated');
    } else {
        header('Location: my_rentals.php?error=rental_failed&message=' . urlencode($result['message']));
    }
    
} catch (Exception $e) {
    error_log('Update rental error: ' . $e->getMessage());
    header('Location: my_rentals.php?error=server_error&message=' . urlencode($e->getMessage()));
}
exit();

function processNewImages(int $rentalId): void {
    $imageRepo = new ImageRepository();
    $uploadDir = __DIR__ . '/../uploads/rentals/';
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    foreach ($_FILES['new_images']['tmp_name'] as $key => $tmpName) {
        if ($_FILES['new_images']['error'][$key] !== UPLOAD_ERR_OK) continue;

        $mimeType = $_FILES['new_images']['type'][$key];
        if (!in_array($mimeType, $allowedTypes)) continue;

        $originalName = $_FILES['new_images']['name'][$key];
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $storedName = bin2hex(random_bytes(16)) . '.' . $extension;
        $targetPath = $uploadDir . $storedName;

        if (move_uploaded_file($tmpName, $targetPath)) {
            list($width, $height) = getimagesize($targetPath);
            $fileSize = $_FILES['new_images']['size'][$key];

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

            
            $imageRepo->save($image);
        }
    }
}