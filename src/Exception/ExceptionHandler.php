<?php

declare(strict_types=1);

namespace Exception;

use DateTime;
use Throwable;

class ExceptionHandler
{
    public static function handle(Throwable $e): void
    {
        try {
            (new self())->logger($e);
        } catch (Throwable) {
            // Logging failure should not hide the original exception
        }

        echo 'The script failed: ' . $e->getMessage() . PHP_EOL;
    }

    private function logger(Throwable $e): void
    {
        $datetime = new DateTime();
        $date     = $datetime->format('Y-m-d');
        $datetime = $datetime->format('Y/m/d H:i:s');

        $loggedMessage =
            $datetime . ' Error: ' . $e->getMessage() . "\n" .
            ' in: '      . $e->getFile()               . "\n" .
            ' on line: ' . $e->getLine()                . "\n" .
            $e->getTraceAsString()                       . "\r\n";

        $logDir = __DIR__ . '/../logs';

        if (!is_dir($logDir) && !mkdir($logDir, 0777, true) && !is_dir($logDir)) {
            throw new \RuntimeException(sprintf('Directory "%s" was not created', $logDir));
        }

        $logPath = $logDir . '/log-' . $date . '.txt';
        file_put_contents($logPath, $loggedMessage, FILE_APPEND | LOCK_EX);
    }
}
