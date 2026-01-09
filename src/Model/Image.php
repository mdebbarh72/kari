<?php
namespace Ycode\Kari\Model;

class Image {
    private ?int $id = null;
    private string $entityType;
    private int $entityId;
    private string $filename;
    private string $storedFilename;
    private string $filePath;
    private int $fileSize;
    private string $mimeType;
    private ?int $width = null;
    private ?int $height = null;
    private bool $isPrimary = false;
    private int $displayOrder = 0;

    public function __construct(
        string $entityType,
        int $entityId,
        string $filename,
        string $storedFilename,
        string $filePath,
        int $fileSize,
        string $mimeType,
        ?int $width = null,
        ?int $height = null
    ) {
        $this->entityType = $entityType;
        $this->entityId = $entityId;
        $this->filename = $filename;
        $this->storedFilename = $storedFilename;
        $this->filePath = $filePath;
        $this->fileSize = $fileSize;
        $this->mimeType = $mimeType;
        $this->width = $width;
        $this->height = $height;
    }

    public function getId(): ?int { return $this->id; }
    public function getEntityType(): string { return $this->entityType; }
    public function getEntityId(): int { return $this->entityId; }
    public function getFilename(): string { return $this->filename; }
    public function getStoredFilename(): string { return $this->storedFilename; }
    public function getFilePath(): string { return $this->filePath; }
    public function getFileSize(): int { return $this->fileSize; }
    public function getMimeType(): string { return $this->mimeType; }
    public function getWidth(): ?int { return $this->width; }
    public function getHeight(): ?int { return $this->height; }
    public function isPrimary(): bool { return $this->isPrimary; }
    
    
    public function setId(int $id): void { $this->id = $id; }
    public function setIsPrimary(bool $isPrimary): void { $this->isPrimary = $isPrimary; }
    public function setDisplayOrder(int $order): void { $this->displayOrder = $order; }
}