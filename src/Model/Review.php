<?php

namespace Ycode\Kari\Model;
use InvalidArgumentException;

class Review {

    private ?int $id = null;
    private int $bookingId;
    private int $userId;
    private int $rentalId;
    private int $rating;
    private ?string $comment = null;
    private ?string $createdAt = null;
    private ?string $updatedAt = null;

    public function __construct(
        int $bookingId,
        int $userId,
        int $rentalId,
        int $rating,
        ?int $id = null,
        ?string $comment = null,
        ?string $createdAt = null,
        ?string $updatedAt = null
    ) {
        $this->id = $id;
        $this->bookingId = $bookingId;
        $this->userId = $userId;
        $this->rentalId = $rentalId;
        $this->rating = $rating;
        $this->comment = $comment;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    
    public function getId(): ?int { return $this->id; }
    public function getBookingId(): int { return $this->bookingId; }
    public function getUserId(): int { return $this->userId; }
    public function getRentalId(): int { return $this->rentalId; }
    public function getRating(): int { return $this->rating; }
    public function getComment(): ?string { return $this->comment; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function getUpdatedAt(): ?string { return $this->updatedAt; }

    
    public function setId(?int $id): void { $this->id = $id; }
    public function setBookingId(int $bookingId): void { $this->bookingId = $bookingId; }
    public function setUserId(int $userId): void { $this->userId = $userId; }
    public function setRentalId(int $rentalId): void { $this->rentalId = $rentalId; }
    public function setRating(int $rating): void { 
        if ($rating < 1 || $rating > 5) {
            throw new InvalidArgumentException('Rating must be between 1 and 5');
        }
        $this->rating = $rating; 
    }
    public function setComment(?string $comment): void { $this->comment = $comment; }
    public function setCreatedAt(?string $createdAt): void { $this->createdAt = $createdAt; }
    public function setUpdatedAt(?string $updatedAt): void { $this->updatedAt = $updatedAt; }

    public function getRatingStars(): string {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    public function isFromBooking(int $bookingId): bool {
        return $this->bookingId === $bookingId;
    }
}