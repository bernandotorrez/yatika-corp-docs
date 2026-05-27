<?php

namespace App\Services\Interfaces;

interface AIClassificationServiceInterface
{
    /**
     * Classify document content and suggest Discipline_Code and Document_Type_Code.
     */
    public function classify(string $fileContent): array;

    /**
     * Extract metadata (title, author, date) from document content.
     */
    public function extractMetadata(string $fileContent): array;
}
