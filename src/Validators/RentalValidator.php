<?php

namespace Ycode\Kari\Validators;

use Ycode\Kari\Model\Rental;

class RentalValidator {
    
    
    public function validate(Rental $rental): void {
        
        if ($rental->getHostId() <= 0) {
            throw new ValidationException('ID hôte invalide');
        }
        
        
        $title = trim($rental->getTitle());
        if (empty($title)) {
            throw new ValidationException('Le titre est obligatoire');
        }
        if (strlen($title) > 100) {
            throw new ValidationException('Le titre ne peut pas dépasser 100 caractères');
        }
        
        
        $description = $rental->getDescription();
        if ($description !== null && strlen($description) > 5000) {
            throw new ValidationException('La description ne peut pas dépasser 5000 caractères');
        }
        
        
        $address = $rental->getAddress();
        if ($address !== null && strlen($address) > 500) {
            throw new ValidationException('L\'adresse ne peut pas dépasser 500 caractères');
        }
        
        
        $city = trim($rental->getCity());
        if (empty($city)) {
            throw new ValidationException('La ville est obligatoire');
        }
        if (strlen($city) > 50) {
            throw new ValidationException('Le nom de ville ne peut pas dépasser 50 caractères');
        }
        
        
        $price = $rental->getPricePerNight();
        if ($price <= 0) {
            throw new ValidationException('Le prix par nuit doit être supérieur à 0');
        }
        if ($price > 10000) {
            throw new ValidationException('Le prix par nuit ne peut pas dépasser 10 000€');
        }
        
        
        $maxGuests = $rental->getMaxGuests();
        if ($maxGuests <= 0) {
            throw new ValidationException('Le nombre maximum de voyageurs doit être supérieur à 0');
        }
        if ($maxGuests > 50) {
            throw new ValidationException('Le nombre maximum de voyageurs ne peut pas dépasser 50');
        }
        
        
        $images = $rental->getImages();
        if ($images !== null && !is_array($images)) {
            throw new ValidationException('Les images doivent être un tableau');
        }
        if ($images !== null && count($images) > 20) {
            throw new ValidationException('Vous ne pouvez pas ajouter plus de 20 images');
        }
        
        
        $amenities = $rental->getAmenities();
        if ($amenities !== null && !is_array($amenities)) {
            throw new ValidationException('Les équipements doivent être un tableau');
        }
        
        
        $rating = $rental->getAverageRating();
        if ($rating !== null && ($rating < 0 || $rating > 5)) {
            throw new ValidationException('La note doit être comprise entre 0 et 5');
        }
        
        
        $totalReviews = $rental->getTotalReviews();
        if ($totalReviews < 0) {
            throw new ValidationException('Le nombre d\'avis ne peut pas être négatif');
        }
    }
    
    
    public function validateImages(array $images): array {
        $validImages = [];
        
        foreach ($images as $image) {
            if (filter_var($image, FILTER_VALIDATE_URL)) {
                $validImages[] = $image;
                continue;
            }
            
            
            if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $image)) {
                $validImages[] = $image;
            }
        }
        
        return $validImages;
    }
}


class ValidationException extends \Exception {
    public function __construct(string $message = "", int $code = 0, ?\Throwable $previous = null) {
        parent::__construct($message, $code, $previous);
    }
}