<?php

use Ycode\Kari\core\Connection;

class ImageManager {
    private $db;
    private $upload_dir = 'uploads/';
    private $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    private $max_size = 5242880; // 5MB
    
    public function __construct() {
        $this->db = Connection::getConnection();
    }
    
    /**
     * Upload une image et l'enregistre en DB
     */
    public function uploadImage($file, $entity_type, $entity_id, $is_primary = false) {
        // Validation
        if (!$this->validateImage($file)) {
            throw new Exception("Image invalide");
        }
        
        // Déterminer le dossier selon le type
        $folder = $this->getStorageFolder($entity_type);
        $full_path = $this->upload_dir . $folder;
        
        if (!file_exists($full_path)) {
            mkdir($full_path, 0755, true);
        }
        
        // Générer un nom unique et sécurisé
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $stored_filename = $this->generateUniqueFilename($entity_type, $entity_id, $extension);
        $file_path = $full_path . '/' . $stored_filename;
        
        // Upload physique
        if (!move_uploaded_file($file['tmp_name'], $file_path)) {
            throw new Exception("Erreur lors de l'upload");
        }
        
        // Obtenir les dimensions
        list($width, $height) = getimagesize($file_path);
        
        // Si c'est l'image principale, désactiver les autres
        if ($is_primary) {
            $this->unsetPrimaryImages($entity_type, $entity_id);
        }
        
        // Enregistrer en DB
        $sql = "INSERT INTO images 
                (entity_type, entity_id, filename, stored_filename, file_path, 
                 file_size, mime_type, width, height, is_primary, storage_type) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'local')";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $entity_type,
            $entity_id,
            $file['name'],
            $stored_filename,
            $file_path,
            $file['size'],
            $file['type'],
            $width,
            $height,
            $is_primary ? 1 : 0
        ]);
        
        return [
            'id' => $this->db->lastInsertId(),
            'path' => $file_path,
            'url' => $this->getImageUrl($file_path)
        ];
    }
    
    /**
     * Récupérer les images d'une entité
     */
    public function getImages($entity_type, $entity_id, $primary_only = false) {
        $sql = "SELECT * FROM images 
                WHERE entity_type = ? AND entity_id = ?";
        
        if ($primary_only) {
            $sql .= " AND is_primary = TRUE";
        } else {
            $sql .= " ORDER BY display_order ASC, created_at ASC";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$entity_type, $entity_id]);
        
        $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Ajouter l'URL accessible
        foreach ($images as &$image) {
            $image['url'] = $this->getImageUrl($image['file_path']);
        }
        
        return $images;
    }
    
    /**
     * Récupérer l'image principale
     */
    public function getPrimaryImage($entity_type, $entity_id) {
        $images = $this->getImages($entity_type, $entity_id, true);
        return $images[0] ?? null;
    }
    
    /**
     * Définir une image comme principale
     */
    public function setPrimaryImage($image_id, $entity_type, $entity_id) {
        // Désactiver toutes les images principales
        $this->unsetPrimaryImages($entity_type, $entity_id);
        
        // Activer celle-ci
        $sql = "UPDATE images SET is_primary = TRUE WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$image_id]);
    }
    
    /**
     * Supprimer une image
     */
    public function deleteImage($image_id) {
        // Récupérer les infos de l'image
        $sql = "SELECT * FROM images WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$image_id]);
        $image = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$image) {
            throw new Exception("Image introuvable");
        }
        
        // Supprimer le fichier physique
        if ($image['storage_type'] === 'local' && file_exists($image['file_path'])) {
            unlink($image['file_path']);
        }
        
        // Supprimer de la DB
        $sql = "DELETE FROM images WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$image_id]);
    }
    
    /**
     * Réorganiser l'ordre des images
     */
    public function reorderImages($image_ids_in_order) {
        foreach ($image_ids_in_order as $order => $image_id) {
            $sql = "UPDATE images SET display_order = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$order, $image_id]);
        }
    }
    
    // ===== MÉTHODES PRIVÉES =====
    
    private function validateImage($file) {
        if (!in_array($file['type'], $this->allowed_types)) {
            return false;
        }
        
        if ($file['size'] > $this->max_size) {
            return false;
        }
        
        return true;
    }
    
    private function getStorageFolder($entity_type) {
        $folders = [
            'user_profile' => 'profiles',
            'rental' => 'rentals',
            'review' => 'reviews'
        ];
        
        return $folders[$entity_type] ?? 'misc';
    }
    
    private function generateUniqueFilename($entity_type, $entity_id, $extension) {
        return $entity_type . '_' . $entity_id . '_' . uniqid() . '.' . $extension;
    }
    
    private function unsetPrimaryImages($entity_type, $entity_id) {
        $sql = "UPDATE images SET is_primary = FALSE 
                WHERE entity_type = ? AND entity_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$entity_type, $entity_id]);
    }
    
    private function getImageUrl($file_path) {
        // Convertir le chemin local en URL
        return '/' . $file_path; // Ex: /uploads/profiles/user_1_abc123.jpg
    }
}

?>