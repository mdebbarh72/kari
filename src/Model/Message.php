<?php

class Complaint {
    private ?int $id = null;
    private int $bookingId;
    private int $userId;
    private ?string $subject = null;
    private string $message;
    private string $status = 'pending';
    private ?int $resolvedBy = null;
    private ?string $resolvedAt = null;
    private ?string $createdAt = null;
    private ?string $updatedAt = null;

    public function __construct(
        int $bookingId,
        int $userId,
        string $message,
        ?int $id = null,
        ?string $subject = null,
        string $status = 'pending',
        ?int $resolvedBy = null,
        ?string $resolvedAt = null,
        ?string $createdAt = null,
        ?string $updatedAt = null
    ) {
        $this->id = $id;
        $this->bookingId = $bookingId;
        $this->userId = $userId;
        $this->subject = $subject;
        $this->message = $message;
        $this->status = $status;
        $this->resolvedBy = $resolvedBy;
        $this->resolvedAt = $resolvedAt;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function getId(): ?int { return $this->id; }
    public function getBookingId(): int { return $this->bookingId; }
    public function getUserId(): int { return $this->userId; }
    public function getSubject(): ?string { return $this->subject; }
    public function getMessage(): string { return $this->message; }
    public function getStatus(): string { return $this->status; }
    public function getResolvedBy(): ?int { return $this->resolvedBy; }
    public function getResolvedAt(): ?string { return $this->resolvedAt; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function getUpdatedAt(): ?string { return $this->updatedAt; }


    public function setId(?int $id): void { $this->id = $id; }
    public function setBookingId(int $bookingId): void { $this->bookingId = $bookingId; }
    public function setUserId(int $userId): void { $this->userId = $userId; }
    public function setSubject(?string $subject): void { $this->subject = $subject; }
    public function setMessage(string $message): void { $this->message = $message; }
    public function setStatus(string $status): void { $this->status = $status; }
    public function setResolvedBy(?int $resolvedBy): void { $this->resolvedBy = $resolvedBy; }
    public function setResolvedAt(?string $resolvedAt): void { $this->resolvedAt = $resolvedAt; }
    public function setCreatedAt(?string $createdAt): void { $this->createdAt = $createdAt; }
    public function setUpdatedAt(?string $updatedAt): void { $this->updatedAt = $updatedAt; }

    public function isPending(): bool {
        return $this->status === 'pending';
    }

    public function isResolved(): bool {
        return $this->status === 'resolved';
    }

    public function isRejected(): bool {
        return $this->status === 'rejected';
    }

    public function resolve(?int $resolvedBy = null): void {
        $this->status = 'resolved';
        $this->resolvedBy = $resolvedBy;
        $this->resolvedAt = date('Y-m-d H:i:s');
    }

    public function reject(?int $resolvedBy = null): void {
        $this->status = 'rejected';
        $this->resolvedBy = $resolvedBy;
        $this->resolvedAt = date('Y-m-d H:i:s');
    }
}