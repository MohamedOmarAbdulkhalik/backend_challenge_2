<?php
namespace LibrarySystem\Services\Notifications;

use LibrarySystem\Core\Interfaces\Notifier;
use LibrarySystem\Core\Traits\LoggingTrait;

class SmsNotifier implements Notifier {
    use LoggingTrait;

    public function send(string $to, string $message): bool {

        $this->log("SMS to {$to}: {$message}");
        return true;
    }
}
