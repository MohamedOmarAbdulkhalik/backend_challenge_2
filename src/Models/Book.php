<?php
namespace LibrarySystem\Models;

use LibrarySystem\Core\Traits\HasUuidTrait;

class Book {
    use HasUuidTrait;

    private string $id;
    private string $title;
    private string $author;
    private bool $available = true;

    public function __construct(string $title, string $author) {
        $this->id = $this->newUuid();
        $this->title = $title;
        $this->author = $author;
    }

    public function getId(): string { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getAuthor(): string { return $this->author; }
    public function isAvailable(): bool { return $this->available; }
    public function setAvailable(bool $state): void { $this->available = $state; }
}
