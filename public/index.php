<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use LibrarySystem\Models\Book;
use LibrarySystem\Models\Users\Librarian;
use LibrarySystem\Models\Users\Member;
use LibrarySystem\Services\Library;
use LibrarySystem\Services\LoanManager;
use LibrarySystem\Services\Notifications\EmailNotifier;

// تهيئة الخدمات
$library   = new Library();
$loan      = new LoanManager();
$notifier  = new EmailNotifier();

// مستخدمان: عضو + أمين مكتبة
$member     = new Member("1",'Ali', 'ali@example.com');
$librarian  = new Librarian("2",'Mona', 'mona@example.com');

$library->registerUser($member);
$library->registerUser($librarian);

// إضافة كتب مبدئية (يمكن إضافة المزيد من الواجهة)
$b1 = new Book('Clean Code', 'Robert C. Martin');
$b2 = new Book('The Pragmatic Programmer', 'Andrew Hunt');
$library->addBook($librarian, $b1);
$library->addBook($librarian, $b2);

// معالجة الطلبات
$msg = '';
$action = $_POST['action'] ?? null;

if ($action === 'borrow') {
    $bookId = $_POST['book_id'] ?? '';
    $book = $library->getBook($bookId);
    if ($book && $book->isAvailable()) {
        if ($loan->borrow($member, $book, 7)) {
            $notifier->send($member->getContact(), "You borrowed '{$book->getTitle()}' for 7 days.");
            $msg = 'Borrowed successfully.';
        } else {
            $msg = 'Borrow failed.';
        }
    } else {
        $msg = 'Book not available.';
    }
}

if ($action === 'return') {
    $bookId = $_POST['book_id'] ?? '';
    $book = $library->getBook($bookId);
    if ($book && !$book->isAvailable()) {
        $fee = $loan->return($book);
        $msg = 'Returned. Late fee: $' . number_format($fee, 2);
    } else {
        $msg = 'Book not borrowed.';
    }
}

if ($action === 'add') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    if ($title && $author) {
        $book = new Book($title, $author);
        if ($library->addBook($librarian, $book)) {
            $msg = 'Book added.';
        } else {
            $msg = 'Only librarians can add books.';
        }
    } else {
        $msg = 'Title and author required.';
    }
}

if ($action === 'remove') {
    $bookId = $_POST['book_id'] ?? '';
    if ($library->removeBook($librarian, $bookId)) {
        $msg = 'Book removed.';
    } else {
        $msg = 'Remove failed.';
    }
}

$query = trim($_GET['q'] ?? '');
$books = $query ? $library->search($query) : $library->allBooks();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Library OOP Demo</title>
<style>
body{font-family:system-ui;margin:24px}
form{margin-bottom:16px;padding:8px;border:1px solid #ddd}
table{width:100%;border-collapse:collapse;margin-top:8px}
td,th{border:1px solid #ddd;padding:8px;text-align:left}
.notice{padding:8px;background:#f5f5f5;margin-bottom:12px;border:1px solid #ddd}
button{cursor:pointer}
</style>
</head>
<body>
<?php if($msg): ?><div class="notice"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

<form method="get">
  <label>Search (title/author):
    <input name="q" value="<?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?>">
  </label>
  <button type="submit">Search</button>
</form>

<form method="post">
  <h3>Add Book (Librarian)</h3>
  <input type="hidden" name="action" value="add">
  <input name="title" placeholder="Title" required>
  <input name="author" placeholder="Author" required>
  <button type="submit">Add</button>
</form>

<table>
  <thead><tr><th>Title</th><th>Author</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach($books as $b): ?>
    <tr>
      <td><?= htmlspecialchars($b->getTitle(), ENT_QUOTES, 'UTF-8') ?></td>
      <td><?= htmlspecialchars($b->getAuthor(), ENT_QUOTES, 'UTF-8') ?></td>
      <td><?= $b->isAvailable() ? 'Available' : 'Borrowed' ?></td>
      <td>
        <?php if($b->isAvailable()): ?>
          <form method="post" style="display:inline">
            <input type="hidden" name="action" value="borrow">
            <input type="hidden" name="book_id" value="<?= htmlspecialchars($b->getId(), ENT_QUOTES, 'UTF-8') ?>">
            <button>Borrow (Member)</button>
          </form>
        <?php else: ?>
          <form method="post" style="display:inline">
            <input type="hidden" name="action" value="return">
            <input type="hidden" name="book_id" value="<?= htmlspecialchars($b->getId(), ENT_QUOTES, 'UTF-8') ?>">
            <button>Return</button>
          </form>
        <?php endif; ?>
        <form method="post" style="display:inline">
          <input type="hidden" name="action" value="remove">
          <input type="hidden" name="book_id" value="<?= htmlspecialchars($b->getId(), ENT_QUOTES, 'UTF-8') ?>">
          <button>Remove (Librarian)</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</body>
</html>
