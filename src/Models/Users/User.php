<?php
namespace LibrarySystem\Models\Users;

abstract class User {
    protected string $id;
    protected string $name;
    protected string $contact; 

    public function __construct(string $id, string $name, string $contact) {
        $this->id = $id; $this->name = $name; $this->contact = $contact;
    }
    public function getId(): string { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getContact(): string { return $this->contact; }

    abstract public function getRole(): string;
}
