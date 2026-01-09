<?php
namespace Ycode\Kari\Repositories;

use Ycode\Kari\Core\Connection;
use Ycode\Kari\Model\Image;
use PDO;

class ImageRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Connection::getConnection();
    }

    public function save(Image $image): bool {
        $sql = "INSERT INTO images (
            entity_type, entity_id, filename, stored_filename, file_path, 
            file_size, mime_type, width, height, is_primary, display_order, storage_type
        ) VALUES (
            :entity_type, :entity_id, :filename, :stored_filename, :file_path,
            :file_size, :mime_type, :width, :height, :is_primary, :display_order, 'local'
        )";

        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':entity_type' => $image->getEntityType(),
            ':entity_id'   => $image->getEntityId(),
            ':filename'    => $image->getFilename(),
            ':stored_filename' => $image->getStoredFilename(),
            ':file_path'   => $image->getFilePath(),
            ':file_size'   => $image->getFileSize(),
            ':mime_type'   => $image->getMimeType(),
            ':width'       => $image->getWidth(),
            ':height'      => $image->getHeight(),
            ':is_primary'  => $image->isPrimary() ? 1 : 0,
            ':display_order'=> 0
        ]);
    }

    public function delete(int $imageId): bool {
        $sql = "DELETE FROM images WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $imageId]);
    }
    
    public function deleteByPath(int $entityId, string $filePath): bool {
        $sql = "DELETE FROM images WHERE entity_id = :entity_id AND file_path = :file_path";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':entity_id' => $entityId,
            ':file_path' => $filePath
        ]);
    }
    
    public function findByRentalId(int $rentalId): array {
        $sql = "SELECT * FROM images WHERE entity_type = 'rental' AND entity_id = :rental_id ORDER BY is_primary DESC, display_order ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':rental_id' => $rentalId]);
        
        $images = [];
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $image = new Image(
                $data['entity_type'],
                $data['entity_id'],
                $data['filename'],
                $data['stored_filename'],
                $data['file_path'],
                $data['file_size'],
                $data['mime_type'],
                $data['width'],
                $data['height']
            );
            $image->setId($data['id']);
            $image->setIsPrimary((bool)$data['is_primary']);
            $image->setDisplayOrder($data['display_order']);
            $images[] = $image;
        }
        
        return $images;
    }
    
    public function findById(int $imageId): ?Image {
        $sql = "SELECT * FROM images WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $imageId]);
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) {
            return null;
        }
        
        $image = new Image(
            $data['entity_type'],
            $data['entity_id'],
            $data['filename'],
            $data['stored_filename'],
            $data['file_path'],
            $data['file_size'],
            $data['mime_type'],
            $data['width'],
            $data['height']
        );
        $image->setId($data['id']);
        $image->setIsPrimary((bool)$data['is_primary']);
        $image->setDisplayOrder($data['display_order']);
        
        return $image;
    }
    
    public function setPrimaryImage(int $imageId, int $rentalId): bool {
       
        $sql1 = "UPDATE images SET is_primary = 0 WHERE entity_type = 'rental' AND entity_id = :rental_id";
        $stmt1 = $this->db->prepare($sql1);
        $stmt1->execute([':rental_id' => $rentalId]);
        
        
        $sql2 = "UPDATE images SET is_primary = 1 WHERE id = :id AND entity_id = :rental_id";
        $stmt2 = $this->db->prepare($sql2);
        return $stmt2->execute([
            ':id' => $imageId,
            ':rental_id' => $rentalId
        ]);
    }
}
