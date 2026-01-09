<?php

namespace Ycode\Kari\Model;

use DateTime;

class Reservation {
    private ?int $id = null;
    private int $userId;
    private int $rentalId;
    private string $checkIn;
    private string $checkOut;
    private int $guestCount = 1;
    private float $totalPrice;
    private string $status = 'confirmed';
    private ?int $cancelledBy = null;
    private ?string $cancelledAt = null;
    private ?string $createdAt = null;
    private ?string $updatedAt = null;
    private ?string $deletedAt = null;

    public function __construct(
        int $userId,
        int $rentalId,
        string $checkIn,
        string $checkOut,
        float $totalPrice,
        ?int $id = null,
        int $guestCount = 1,
        string $status = 'confirmed',
        ?int $cancelledBy = null,
        ?string $cancelledAt = null,
        ?string $createdAt = null,
        ?string $updatedAt = null,
        ?string $deletedAt = null
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->rentalId = $rentalId;
        $this->checkIn = $checkIn;
        $this->checkOut = $checkOut;
        $this->guestCount = $guestCount;
        $this->totalPrice = $totalPrice;
        $this->status = $status;
        $this->cancelledBy = $cancelledBy;
        $this->cancelledAt = $cancelledAt;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
        $this->deletedAt = $deletedAt;
    }

    
    public function getId(): ?int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getRentalId(): int { return $this->rentalId; }
    public function getCheckIn(): string { return $this->checkIn; }
    public function getCheckOut(): string { return $this->checkOut; }
    public function getGuestCount(): int { return $this->guestCount; }
    public function getTotalPrice(): float { return $this->totalPrice; }
    public function getStatus(): string { return $this->status; }
    public function getCancelledBy(): ?int { return $this->cancelledBy; }
    public function getCancelledAt(): ?string { return $this->cancelledAt; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function getUpdatedAt(): ?string { return $this->updatedAt; }
    public function getDeletedAt(): ?string { return $this->deletedAt; }

    
    public function setId(?int $id): void { $this->id = $id; }
    public function setUserId(int $userId): void { $this->userId = $userId; }
    public function setRentalId(int $rentalId): void { $this->rentalId = $rentalId; }
    public function setCheckIn(string $checkIn): void { $this->checkIn = $checkIn; }
    public function setCheckOut(string $checkOut): void { $this->checkOut = $checkOut; }
    public function setGuestCount(int $guestCount): void { $this->guestCount = $guestCount; }
    public function setTotalPrice(float $totalPrice): void { $this->totalPrice = $totalPrice; }
    public function setStatus(string $status): void { $this->status = $status; }
    public function setCancelledBy(?int $cancelledBy): void { $this->cancelledBy = $cancelledBy; }
    public function setCancelledAt(?string $cancelledAt): void { $this->cancelledAt = $cancelledAt; }
    public function setCreatedAt(?string $createdAt): void { $this->createdAt = $createdAt; }
    public function setUpdatedAt(?string $updatedAt): void { $this->updatedAt = $updatedAt; }
    public function setDeletedAt(?string $deletedAt): void { $this->deletedAt = $deletedAt; }

    
    public function isConfirmed(): bool {
        return $this->status === 'confirmed';
    }

    public function isCancelled(): bool {
        return $this->status === 'cancelled';
    }

    public function cancel(?int $cancelledBy = null): void {
        $this->status = 'cancelled';
        $this->cancelledBy = $cancelledBy;
        $this->cancelledAt = date('Y-m-d H:i:s');
    }

    public function getNightsCount(): int {
        $checkIn = new DateTime($this->checkIn);
        $checkOut = new DateTime($this->checkOut);
        return $checkOut->diff($checkIn)->days;
    }
}