<?php

namespace App\Exceptions;

use RuntimeException;

class FileValidationException extends RuntimeException
{
    private string $field;

    public function __construct(string $message, string $field = 'file')
    {
        parent::__construct($message);
        $this->field = $field;
    }

    public function getField(): string
    {
        return $this->field;
    }

    public static function invalidMimeType(string $mimeType, array $allowed): self
    {
        $allowedList = implode(', ', $allowed);

        return new self(
            "File type '{$mimeType}' is not allowed. Accepted types: {$allowedList}.",
            'file'
        );
    }

    public static function fileTooLarge(int $sizeBytes, int $maxBytes): self
    {
        $sizeMB = round($sizeBytes / (1024 * 1024), 2);
        $maxMB = $maxBytes / (1024 * 1024);

        return new self(
            "File size ({$sizeMB} MB) exceeds the maximum allowed size ({$maxMB} MB).",
            'file'
        );
    }
}
