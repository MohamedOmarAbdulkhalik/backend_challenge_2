<?php
namespace LibrarySystem\Core\Traits;

trait HasUuidTrait {
    protected function newUuid(): string {
        return bin2hex(random_bytes(16));
    }
}
