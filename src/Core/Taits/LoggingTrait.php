<?php
namespace LibrarySystem\Core\Traits;

trait LoggingTrait {
    protected function log(string $message): void {
        $dir = __DIR__ . '/../../../storage/logs';
        if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
        $file = $dir . '/app.log';
        $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
        @file_put_contents($file, $line, FILE_APPEND);
    }
}
