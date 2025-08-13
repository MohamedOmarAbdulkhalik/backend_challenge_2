<?php
namespace LibrarySystem\Models\Users;

class Librarian extends User {
    public function getRole(): string { return 'librarian'; }
}
