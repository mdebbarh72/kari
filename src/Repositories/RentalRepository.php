<?php

namespace Ycode\Kari\Repositories;

use Ycode\Kari\core\Connection;
use Ycode\Kari\Model\Rental;
use Ycode\Kari\Repositories\ImageRepository;
use DateTime;
use Exception;
use PDO;
use PDOException;

class RentalRepository {
    private PDO $db;
    
    public function __construct() {
        $this->db = Connection::getConnection();
    }

    
    public function findById(int $id): ?Rental {
        $sql = "SELECT * FROM rentals WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) {
            return null;
        }
        
        return $this->hydrate($data);
    }

    
    public function findAll(): array {
        $sql = "SELECT * FROM rentals WHERE deleted_at IS NULL ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);
        
        $rentals = [];
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $rentals[] = $this->hydrate($data);
        }
        
        return $rentals;
    }

   
    public function findByHostId(int $hostId): array {
        $sql = "SELECT * FROM rentals WHERE host_id = :host_id AND deleted_at IS NULL ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':host_id' => $hostId]);
        
        $rentals = [];
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $rentals[] = $this->hydrate($data);
        }
        
        return $rentals;
    }

    
    public function findActive(): array {
        $sql = "SELECT * FROM rentals WHERE is_active = TRUE AND deleted_at IS NULL ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);
        
        $rentals = [];
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $rentals[] = $this->hydrate($data);
        }
        
        return $rentals;
    }

    
    public function findByCity(string $city): array {
        $sql = "SELECT * FROM rentals WHERE city = :city AND is_active = TRUE AND deleted_at IS NULL ORDER BY price_per_night ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':city' => $city]);
        
        $rentals = [];
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $rentals[] = $this->hydrate($data);
        }
        
        return $rentals;
    }

    
    public function search(?string $city = null, ?float $maxPrice = null, ?int $minGuests = null, ?string $checkIn = null, ?string $checkOut = null): array {
        $sql = "SELECT DISTINCT r.* FROM rentals r WHERE r.is_active = TRUE AND r.deleted_at IS NULL";
        $params = [];
        
        if ($city) {
            $sql .= " AND r.city LIKE :city";
            $params[':city'] = "%$city%";
        }
        
        if ($maxPrice) {
            $sql .= " AND r.price_per_night <= :max_price";
            $params[':max_price'] = $maxPrice;
        }
        
        if ($minGuests) {
            $sql .= " AND r.max_guests >= :min_guests";
            $params[':min_guests'] = $minGuests;
        }
        
        
        if ($checkIn && $checkOut) {
            $sql .= " AND r.id NOT IN (
                SELECT b.rental_id FROM bookings b 
                WHERE b.status = 'confirmed' 
                AND b.deleted_at IS NULL
                AND NOT (:check_out <= b.check_in OR :check_in >= b.check_out)
            )";
            $params[':check_in'] = $checkIn;
            $params[':check_out'] = $checkOut;
        }
        
        $sql .= " ORDER BY r.average_rating DESC, r.price_per_night ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        $rentals = [];
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $rentals[] = $this->hydrate($data);
        }
        
        return $rentals;
    }

    
    public function findTopRated(int $limit = 10): array {
        $sql = "SELECT * FROM rentals 
                WHERE average_rating >= 4.0 
                AND is_active = TRUE 
                AND deleted_at IS NULL 
                ORDER BY average_rating DESC, total_reviews DESC 
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $rentals = [];
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $rentals[] = $this->hydrate($data);
        }
        
        return $rentals;
    }

    
    public function save(Rental $rental): bool {
        if ($rental->getId() === null) {
            return $this->insert($rental);
        } else {
            return $this->update($rental);
        }
    }

    
    
private function insert(Rental $rental): bool {
    try{
    $sql = "INSERT INTO rentals (
        host_id, title, description, address, city, 
        price_per_night, max_guests, amenities, 
        is_active, average_rating, total_reviews
    ) VALUES (
        :host_id, :title, :description, :address, :city,
        :price_per_night, :max_guests, :amenities,
        :is_active, :average_rating, :total_reviews
    )";
    
    $stmt = $this->db->prepare($sql);
    $success = $stmt->execute([
        ':host_id' => $rental->getHostId(),
        ':title' => $rental->getTitle(),
        ':description' => $rental->getDescription(),
        ':address' => $rental->getAddress(), 
        ':city' => $rental->getCity(),
        ':price_per_night' => $rental->getPricePerNight(),
        ':max_guests' => $rental->getMaxGuests(),
        ':amenities' => $rental->getAmenities() ? json_encode($rental->getAmenities()) : null,
        ':is_active' => $rental->getIsActive() ? 1 : 0,
        ':average_rating' => $rental->getAverageRating(),
        ':total_reviews' => $rental->getTotalReviews()
    ]);
}catch(PDOException $e)
{
    throw new Exception('failed to insert rental'.$e->getMessage());
}
    
    if ($success) {
        $rental->setId($this->db->lastInsertId());
    }
    
    return $success;
}


private function update(Rental $rental): bool {
    $sql = "UPDATE rentals SET 
        host_id = :host_id,
        title = :title,
        description = :description,
        address = :address,
        city = :city,
        price_per_night = :price_per_night,
        max_guests = :max_guests,
        amenities = :amenities,
        is_active = :is_active,
        average_rating = :average_rating,
        total_reviews = :total_reviews,
        updated_at = CURRENT_TIMESTAMP
        WHERE id = :id AND deleted_at IS NULL";
    
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':id' => $rental->getId(),
        ':host_id' => $rental->getHostId(),
        ':title' => $rental->getTitle(),
        ':description' => $rental->getDescription(),
        ':address' => $rental->getAddress(),
        ':city' => $rental->getCity(),
        ':price_per_night' => $rental->getPricePerNight(),
        ':max_guests' => $rental->getMaxGuests(),
        ':amenities' => $rental->getAmenities() ? json_encode($rental->getAmenities()) : null,
        ':is_active' => $rental->getIsActive() ? 1 : 0,
        ':average_rating' => $rental->getAverageRating(),
        ':total_reviews' => $rental->getTotalReviews()
    ]);
}
    
    public function delete(int $id): bool {
        $sql = "UPDATE rentals SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    
    public function hardDelete(int $id): bool {
        $sql = "DELETE FROM rentals WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    
    public function activate(int $id): bool {
        $sql = "UPDATE rentals SET is_active = TRUE WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    
    public function deactivate(int $id): bool {
        $sql = "UPDATE rentals SET is_active = FALSE WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    
    public function getStatistics(?int $hostId = null): array {
        $sql = "SELECT 
            COUNT(*) as total_rentals,
            SUM(CASE WHEN is_active = TRUE THEN 1 ELSE 0 END) as active_rentals,
            AVG(average_rating) as avg_rating,
            SUM(total_reviews) as total_reviews
            FROM rentals 
            WHERE deleted_at IS NULL";
        
        $params = [];
        if ($hostId) {
            $sql .= " AND host_id = :host_id";
            $params[':host_id'] = $hostId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    public function isAvailable(int $rentalId, string $checkIn, string $checkOut): bool {
        $sql = "SELECT COUNT(*) as conflict_count 
                FROM bookings 
                WHERE rental_id = :rental_id 
                AND status = 'confirmed' 
                AND deleted_at IS NULL
                AND NOT (:check_out <= check_in OR :check_in >= check_out)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':rental_id' => $rentalId,
            ':check_in' => $checkIn,
            ':check_out' => $checkOut
        ]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['conflict_count'] == 0;
    }

    
    public function findAvailable(string $checkIn, string $checkOut, ?string $city = null, ?int $guests = null): array {
        $sql = "SELECT r.* FROM rentals r 
                WHERE r.is_active = TRUE 
                AND r.deleted_at IS NULL";
        
        $params = [];
        
        if ($city) {
            $sql .= " AND r.city = :city";
            $params[':city'] = $city;
        }
        
        if ($guests) {
            $sql .= " AND r.max_guests >= :guests";
            $params[':guests'] = $guests;
        }
        
        
        $sql .= " AND r.id NOT IN (
            SELECT b.rental_id FROM bookings b 
            WHERE b.status = 'confirmed' 
            AND b.deleted_at IS NULL
            AND NOT (:check_out <= b.check_in OR :check_in >= b.check_out)
        )";
        
        $params[':check_in'] = $checkIn;
        $params[':check_out'] = $checkOut;
        
        $sql .= " ORDER BY r.price_per_night ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        $rentals = [];
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $rentals[] = $this->hydrate($data);
        }
        
        return $rentals;
    }

   
    public function updateRating(int $rentalId): bool {
        $sql = "UPDATE rentals r
                SET average_rating = (
                    SELECT AVG(rating) FROM reviews 
                    WHERE rental_id = :rental_id
                ),
                total_reviews = (
                    SELECT COUNT(*) FROM reviews 
                    WHERE rental_id = :rental_id
                ),
                updated_at = CURRENT_TIMESTAMP
                WHERE r.id = :rental_id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':rental_id' => $rentalId]);
    }

    
    public function calculatePrice(int $rentalId, string $checkIn, string $checkOut, int $guests): ?float {
        $rental = $this->findById($rentalId);
        if (!$rental) {
            return null;
        }
        
        
        $checkInDate = new DateTime($checkIn);
        $checkOutDate = new DateTime($checkOut);
        $nights = $checkOutDate->diff($checkInDate)->days;
        
        return $rental->getPricePerNight() * $nights;
    }

    
    public function isHost(int $rentalId, int $userId): bool {
        $sql = "SELECT COUNT(*) as count FROM rentals 
                WHERE id = :rental_id AND host_id = :user_id AND deleted_at IS NULL";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':rental_id' => $rentalId,
            ':user_id' => $userId
        ]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    
    public function getCities(): array {
        $sql = "SELECT DISTINCT city FROM rentals 
                WHERE is_active = TRUE AND deleted_at IS NULL 
                ORDER BY city ASC";
        
        $stmt = $this->db->query($sql);
        
        $cities = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $cities[] = $row['city'];
        }
        
        return $cities;
    }

    
    private function hydrate(array $data): Rental {
    // 1. Fetch images for this rental
    $imageRepo = new ImageRepository();
    $rawImages = $imageRepo->findByRentalId($data['id']);

    // 2. Extract just the file paths (strings) from the database results
    $imagePaths = [];
    foreach ($rawImages as $img) {
        // Ensure we use the correct column name from your DB structure
        $imagePaths[] = $img['file_path']; 
    }

    
    return new Rental(
        $data['host_id'],
        $data['title'],
        $data['city'],
        (float) $data['price_per_night'],
        (int) $data['max_guests'],
        $data['id'],
        $data['description'],
        $data['address'],
        $imagePaths, 
        $data['amenities'] ? json_decode($data['amenities'], true) : null,
        (bool) $data['is_active'],
        $data['average_rating'] !== null ? (float) $data['average_rating'] : null,
        (int) $data['total_reviews'],
        $data['created_at'],
        $data['updated_at'],
        $data['deleted_at']
    );
}
}

?>