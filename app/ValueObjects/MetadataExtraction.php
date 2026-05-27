<?php

namespace App\ValueObjects;

class MetadataExtraction
{
    public function __construct(
        public readonly ?string $title,
        public readonly ?string $author,
        public readonly ?string $date,
    ) {}

    /**
     * Create an empty metadata extraction (fallback).
     */
    public static function empty(): self
    {
        return new self(
            title: null,
            author: null,
            date: null,
        );
    }
}
