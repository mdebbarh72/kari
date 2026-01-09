<?php 

namespace Ycode\Kari\Model;


class Availability {
    private ?int $id = null;
    private int $rentalId;
    private string $date;
    private bool $isAvailable = true;
    private ?string $createdAt = null;

    public function __construct(
        int $rentalId,
        string $date,
        ?int $id = null,
        bool $isAvailable = true,
        ?string $createdAt = null
    ) {
        $this->id = $id;
        $this->rentalId = $rentalId;
        $this->date = $date;
        $this->isAvailable = $isAvailable;
        $this->createdAt = $createdAt;
    }

    public function getId(): ?int { return $this->id; }
    public function getRentalId(): int { return $this->rentalId; }
    public function getDate(): string { return $this->date; }
    public function getIsAvailable(): bool { return $this->isAvailable; }
    public function getCreatedAt(): ?string { return $this->createdAt; }

    public function setId(?int $id): void { $this->id = $id; }
    public function setRentalId(int $rentalId): void { $this->rentalId = $rentalId; }
    public function setDate(string $date): void { $this->date = $date; }
    public function setIsAvailable(bool $isAvailable): void { $this->isAvailable = $isAvailable; }
    public function setCreatedAt(?string $createdAt): void { $this->createdAt = $createdAt; }

    public function isBooked(): bool {
        return !$this->isAvailable;
    }

    public function getDateFormatted(string $format = 'Y-m-d'): string {
        return date($format, strtotime($this->date));
    }
}