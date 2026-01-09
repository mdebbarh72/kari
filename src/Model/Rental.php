<?php

namespace Ycode\Kari\Model;

class Rental {

    private ?int $id = null;
    private int $hostId;
    private string $title;
    private ?string $description = null;
    private ?string $address = null;
    private string $city;
    private float $pricePerNight;
    private int $maxGuests;
    private ?array $images = null;
    private ?array $amenities = null;
    private bool $isActive = true;
    private ?float $averageRating = null;
    private int $totalReviews = 0;
    private ?string $createdAt = null;
    private ?string $updatedAt = null;
    private ?string $deletedAt = null;

    public function __construct(
        int $hostId,
        string $title,
        string $city,
        float $pricePerNight,
        int $maxGuests,
        ?int $id = null,
        ?string $description = null,
        ?string $address = null,
        ?array $images = null,
        ?array $amenities = null,
        bool $isActive = true,
        ?float $averageRating = null,
        int $totalReviews = 0,
        ?string $createdAt = null,
        ?string $updatedAt = null,
        ?string $deletedAt = null
    ) {
        $this->id = $id;
        $this->hostId = $hostId;
        $this->title = $title;
        $this->description = $description;
        $this->address = $address;
        $this->city = $city;
        $this->pricePerNight = $pricePerNight;
        $this->maxGuests = $maxGuests;
        $this->images = $images;
        $this->amenities = $amenities;
        $this->isActive = $isActive;
        $this->averageRating = $averageRating;
        $this->totalReviews = $totalReviews;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
        $this->deletedAt = $deletedAt;
    }

    
    public function getId(): ?int { return $this->id; }
    public function getHostId(): int { return $this->hostId; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): ?string { return $this->description; }
    public function getAddress(): ?string { return $this->address; }
    public function getCity(): string { return $this->city; }
    public function getPricePerNight(): float { return $this->pricePerNight; }
    public function getMaxGuests(): int { return $this->maxGuests; }
    public function getImages(): ?array { return $this->images; }
    public function getAmenities(): ?array { return $this->amenities; }
    public function getIsActive(): bool { return $this->isActive; }
    public function getAverageRating(): ?float { return $this->averageRating; }
    public function getTotalReviews(): int { return $this->totalReviews; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function getUpdatedAt(): ?string { return $this->updatedAt; }
    public function getDeletedAt(): ?string { return $this->deletedAt; }

    
    public function setId(?int $id): void { $this->id = $id; }
    public function setHostId(int $hostId): void { $this->hostId = $hostId; }
    public function setTitle(string $title): void { $this->title = $title; }
    public function setDescription(?string $description): void { $this->description = $description; }
    public function setAddress(?string $address): void { $this->address = $address; }
    public function setCity(string $city): void { $this->city = $city; }
    public function setPricePerNight(float $pricePerNight): void { $this->pricePerNight = $pricePerNight; }
    public function setMaxGuests(int $maxGuests): void { $this->maxGuests = $maxGuests; }
    public function setImages(?array $images): void { $this->images = $images; }
    public function setAmenities(?array $amenities): void { $this->amenities = $amenities; }
    public function setIsActive(bool $isActive): void { $this->isActive = $isActive; }
    public function setAverageRating(?float $averageRating): void { $this->averageRating = $averageRating; }
    public function setTotalReviews(int $totalReviews): void { $this->totalReviews = $totalReviews; }
    public function setCreatedAt(?string $createdAt): void { $this->createdAt = $createdAt; }
    public function setUpdatedAt(?string $updatedAt): void { $this->updatedAt = $updatedAt; }
    public function setDeletedAt(?string $deletedAt): void { $this->deletedAt = $deletedAt; }

    
    public function getDisplayRating(): string {
        return $this->averageRating ? number_format($this->averageRating, 1) : '0.0';
    }

    public function addImage(string $image): void {
        if ($this->images === null) {
            $this->images = [];
        }
        $this->images[] = $image;
    }

    public function addAmenity(string $amenity): void {
        if ($this->amenities === null) {
            $this->amenities = [];
        }
        $this->amenities[] = $amenity;
    }
}