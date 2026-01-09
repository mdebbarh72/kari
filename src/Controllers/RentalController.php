<?php

namespace Ycode\Kari\Controllers;

use Ycode\Kari\Model\Rental;
use Ycode\Kari\Repositories\RentalRepository;
use Ycode\Kari\Repositories\UserRepository;
use Ycode\Kari\Validators\RentalValidator;
use Ycode\Kari\Validators\ValidationException;

class RentalController {
    private RentalRepository $rentalRepository;
    private UserRepository $userRepository;
    private RentalValidator $validator;
    
    public function __construct() {
        $this->rentalRepository = new RentalRepository();
        $this->userRepository = new UserRepository();
        $this->validator = new RentalValidator();
    }
    
    
    public function createRental(Rental $rental): array {
        try {
            
            $this->validator->validate($rental);
            
            
            $host = $this->userRepository->findById($rental->getHostId());
            if (!$host) {
                throw new ValidationException('Hôte introuvable');
            }
            
            if ($host->getRole()!=='host') {
                throw new ValidationException('Seuls les hôtes peuvent créer des logements');
            }
            
            
            $success = $this->rentalRepository->save($rental);
            
            if ($success) {
                return [
                    'success' => true,
                    'rental_id' => $rental->getId(),
                    'message' => 'Logement créé avec succès'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erreur lors de la création du logement'
                ];
            }
            
        } catch (ValidationException $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            error_log('RentalController error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Une erreur est survenue lors de la création du logement'
            ];
        }
    }
    
    
    public function updateRental(Rental $rental): array {
        try {
            
            $this->validator->validate($rental);
            
            
            $existingRental = $this->rentalRepository->findById($rental->getId());
            if (!$existingRental) {
                throw new ValidationException('Logement introuvable');
            }
            
            
            if ($existingRental->getHostId() !== $rental->getHostId()) {
                throw new ValidationException('Vous n\'êtes pas autorisé à modifier ce logement');
            }
            
            
            $success = $this->rentalRepository->save($rental);
            
            if ($success) {
                return [
                    'success' => true,
                    'message' => 'Logement mis à jour avec succès'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erreur lors de la mise à jour du logement'
                ];
            }
            
        } catch (ValidationException $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            error_log('RentalController error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Une erreur est survenue lors de la mise à jour du logement'
            ];
        }
    }
    

    public function deleteRental(int $rentalId, int $userId): array {
        try {
            
            $rental = $this->rentalRepository->findById($rentalId);
            if (!$rental) {
                throw new ValidationException('Logement introuvable');
            }
            
            
            if ($rental->getHostId() !== $userId) {
                throw new ValidationException('Vous n\'êtes pas autorisé à supprimer ce logement');
            }
            
            
            $success = $this->rentalRepository->delete($rentalId);
            
            if ($success) {
                return [
                    'success' => true,
                    'message' => 'Logement supprimé avec succès'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erreur lors de la suppression du logement'
                ];
            }
            
        } catch (ValidationException $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            error_log('RentalController error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression du logement'
            ];
        }
    }
    
    
    public function getHostRentals(int $hostId): array {
        try {
            $rentals = $this->rentalRepository->findByHostId($hostId);
            
            return [
                'success' => true,
                'rentals' => $rentals
            ];
            
        } catch (\Exception $e) {
            error_log('RentalController error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erreur lors de la récupération des logements',
                'rentals' => []
            ];
        }
    }
    
    
    public function getRentalById(int $rentalId, ?int $userId = null): array {
        try {
            $rental = $this->rentalRepository->findById($rentalId);
            
            if (!$rental) {
                return [
                    'success' => false,
                    'message' => 'Logement introuvable'
                ];
            }
            
            
            if ($userId && $rental->getHostId() !== $userId) {
                return [
                    'success' => false,
                    'message' => 'Accès non autorisé à ce logement'
                ];
            }
            
            return [
                'success' => true,
                'rental' => $rental
            ];
            
        } catch (\Exception $e) {
            error_log('RentalController error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erreur lors de la récupération du logement'
            ];
        }
    }
    

    public function toggleRentalStatus(int $rentalId, int $userId): array {
        try {
           
            $rental = $this->rentalRepository->findById($rentalId);
            if (!$rental) {
                throw new ValidationException('Logement introuvable');
            }
            
            
            if ($rental->getHostId() !== $userId) {
                throw new ValidationException('Vous n\'êtes pas autorisé à modifier ce logement');
            }
            
            
            $newStatus = !$rental->getIsActive();
            
            if ($newStatus) {
                $success = $this->rentalRepository->activate($rentalId);
                $message = 'Logement activé avec succès';
            } else {
                $success = $this->rentalRepository->deactivate($rentalId);
                $message = 'Logement désactivé avec succès';
            }
            
            if ($success) {
                return [
                    'success' => true,
                    'message' => $message,
                    'is_active' => $newStatus
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erreur lors de la modification du statut'
                ];
            }
            
        } catch (ValidationException $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            error_log('RentalController error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Une erreur est survenue'
            ];
        }
    }
}