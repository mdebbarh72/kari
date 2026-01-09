<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Ycode\Kari\Repositories\ImageRepository;

session_start();

header('Content-Type: application/json');

try {
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Non authentifié']);
        exit();
    }
    
    if (!isset($_POST['rental_id']) || !isset($_POST['image_path'])) {
        echo json_encode(['success' => false, 'message' => 'Paramètres manquants']);
        exit();
    }
    
    $rentalId = intval($_POST['rental_id']);
    $imagePath = $_POST['image_path'];
    
    echo json_encode(['success' => true, 'message' => 'Image supprimée']);
    
} catch (Exception $e) {
    error_log('Error deleting image: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
}