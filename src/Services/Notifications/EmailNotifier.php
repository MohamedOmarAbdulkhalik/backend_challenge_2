<?php
namespace LibrarySystem\Services\Notifications;

use LibrarySystem\Core\Interfaces\Notifier;
use LibrarySystem\Core\Traits\LoggingTrait;

class EmailNotifier implements Notifier {
    use LoggingTrait;

    public function send(string $to, string $message): bool {

        $this->log("Email to {$to}: {$message}");
        return true;
    }
}
