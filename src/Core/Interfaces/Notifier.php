<?php
namespace LibrarySystem\Core\Interfaces;

interface Notifier {
    public function send(string $to, string $message): bool;
}
