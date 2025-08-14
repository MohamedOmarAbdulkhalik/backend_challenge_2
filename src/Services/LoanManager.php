<?php
namespace LibrarySystem\Services;

use LibrarySystem\Core\Traits\LoggingTrait;
use LibrarySystem\Models\Book;
use LibrarySystem\Models\Users\Member;
use DateInterval;
use DateTime;

class LoanManager {
    use LoggingTrait;

    private array $loans = []; // [bookId => ['userId'=>..., 'due'=>DateTime]]

    public function borrow(Member $member, Book $book, int $days = 14): bool {
        if (!$book->isAvailable()) return false;
        $book->setAvailable(false);
        $due = (new DateTime())->add(new DateInterval('P' . $days . 'D'));
        $this->loans[$book->getId()] = ['userId' => $member->getId(), 'due' => $due];
        $this->log("Borrow: {$member->getName()} -> {$book->getTitle()} due {$due->format('Y-m-d')}");
        return true;
    }

    public function return(Book $book): float {
        $bookId = $book->getId();
        $fee = 0.0;
        if (isset($this->loans[$bookId])) {
            $due = $this->loans[$bookId]['due'];
            $today = new DateTime();
            if ($today > $due) {
                $diff = $due->diff($today)->days;
                $fee = $diff * 0.5; // 0.5$ لليوم
            }
            unset($this->loans[$bookId]);
        }
        $book->setAvailable(true);
        $this->log("Return: {$book->getTitle()} fee={$fee}");
        return $fee;
    }

    public function getLoanInfo(string $bookId): ?array {
        return $this->loans[$bookId] ?? null;
    }
}
