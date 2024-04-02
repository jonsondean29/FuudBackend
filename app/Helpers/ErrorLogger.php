<?php

namespace App\Helpers ;

class ErrorLogger
{
    public static function logError($errorMessage)
    {
        // error file path inside storage 
        $logFile = storage_path('logs/error.log');

        // get timestamp for the error captured 
        $timestamp = now()->format('Y-m-d H:i:s');

        // get the error message
        $logMessage = "[$timestamp] Error: $errorMessage" . PHP_EOL;

        // append error message inside the file 
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}