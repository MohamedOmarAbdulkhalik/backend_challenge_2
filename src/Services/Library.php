<?php
namespace LibrarySystem\Services;

use LibrarySystem\Core\Traits\LoggingTrait;
use LibrarySystem\Models\Book;
use LibrarySystem\Models\Users\User;
use LibrarySystem\Models\Users\Member;
use LibrarySystem\Models\Users\Librarian;

class Library {
    use LoggingTrait;

    /** @var Book[] */
    private array $books = [];
    /** @var User[] */
    private array $users = [];

    public function registerUser(User $user): void {
        $this->users[$user->getId()] = $user;
        $this->log("User registered: {$user->getName()} ({$user->getRole()})");
    }

    public function addBook(User $by, Book $book): bool {
        if (!$by instanceof Librarian) return false;
        $this->books[$book->getId()] = $book;
        $this->log("Book added by {$by->getName()}: {$book->getTitle()}");
        return true;
    }

    public function removeBook(User $by, string $bookId): bool {
        if (!$by instanceof Librarian) return false;
        if (!isset($this->books[$bookId])) return false;
        $title = $this->books[$bookId]->getTitle();
        unset($this->books[$bookId]);
        $this->log("Book removed by {$by->getName()}: {$title}");
        return true;
    }

    /** @return Book[] */
    public function search(string $query): array {
        $q = mb_strtolower(trim($query));
        return array_values(array_filter($this->books, function(Book $b) use ($q){
            return str_contains(mb_strtolower($b->getTitle()), $q)
                || str_contains(mb_strtolower($b->getAuthor()), $q);
        }));
    }

    /** @return Book[] */
    public function allBooks(): array {
        return array_values($this->books);
    }

    public function getBook(string $id): ?Book {
        return $this->books[$id] ?? null;
    }
}
