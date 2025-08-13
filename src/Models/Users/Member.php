<?php
namespace LibrarySystem\Models\Users;

class Member extends User {
    public function getRole(): string { return 'member'; }
}
