<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Ycode\Kari\Controllers\RentalController;

session_start();

header('Content-Type: application/json');

try {
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Non authentifié']);
        exit();
    }
    
    if (!isset($_GET['id'])) {
        echo json_encode(['success' => false, 'message' => 'ID manquant']);
        exit();
    }
    
    $rentalId = intval($_GET['id']);
    $user = unserialize($_SESSION['user']);
    
    $controller = new RentalController();
    $result = $controller->getRentalById($rentalId, $user->getId());
    
    if ($result['success']) {
        $rental = $result['rental'];
        
        // Get images for this rental
        $images = [];
        if ($rental->getImages()) {
            $images = $rental->getImages();
        }
        
        echo json_encode([
            'success' => true,
            'rental' => [
                'id' => $rental->getId(),
                'host_id' => $rental->getHostId(),
                'title' => $rental->getTitle(),
                'description' => $rental->getDescription(),
                'address' => $rental->getAddress(),
                'city' => $rental->getCity(),
                'price_per_night' => $rental->getPricePerNight(),
                'max_guests' => $rental->getMaxGuests(),
                'amenities' => $rental->getAmenities(),
                'is_active' => $rental->getIsActive(),
                'images' => $images
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => $result['message']]);
    }
    
} catch (Exception $e) {
    error_log('Error in get-rental-data: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
}