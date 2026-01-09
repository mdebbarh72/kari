<?php
namespace Ycode\Kari\Model;

class Favorite {

    private int $userId;
    private int $rentalId;
    private ?string $createdAt = null;

    public function __construct(
        int $userId,
        int $rentalId,
        ?string $createdAt = null
    ) {
        $this->userId = $userId;
        $this->rentalId = $rentalId;
        $this->createdAt = $createdAt;
    }

    public function getUserId(): int { return $this->userId; }
    public function getRentalId(): int { return $this->rentalId; }
    public function getCreatedAt(): ?string { return $this->createdAt; }

    public function setUserId(int $userId): void { $this->userId = $userId; }
    public function setRentalId(int $rentalId): void { $this->rentalId = $rentalId; }
    public function setCreatedAt(?string $createdAt): void { $this->createdAt = $createdAt; }

    public function getKey(): string {
        return $this->userId . '_' . $this->rentalId;
    }
}