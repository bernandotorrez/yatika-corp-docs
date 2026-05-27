<?php

namespace App\ValueObjects;

class ClassificationSuggestion
{
    public function __construct(
        public readonly ?string $disciplineCode,
        public readonly ?string $documentTypeCode,
        public readonly bool $isValid,
    ) {}

    /**
     * Create a valid classification suggestion.
     */
    public static function valid(string $disciplineCode, string $documentTypeCode): self
    {
        return new self(
            disciplineCode: $disciplineCode,
            documentTypeCode: $documentTypeCode,
            isValid: true,
        );
    }

    /**
     * Create an invalid/empty classification suggestion (fallback).
     */
    public static function invalid(): self
    {
        return new self(
            disciplineCode: null,
            documentTypeCode: null,
            isValid: false,
        );
    }
}
