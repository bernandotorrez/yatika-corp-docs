<?php

namespace App\Services\Interfaces;

use App\ValueObjects\DocumentNumber;

interface NumberGeneratorServiceInterface
{
    /**
     * Generate a general document number in format: Discipline-Type-Origin-Number
     */
    public function generateGeneralNumber(string $discipline, string $type, string $origin): string;

    /**
     * Generate a technical document number in format: Project-Discipline-Type-Area-Origin-Number
     */
    public function generateTechnicalNumber(string $project, string $discipline, string $type, string $area, string $origin): string;

    /**
     * Parse a document number string into its constituent segments.
     *
     * @throws \App\Exceptions\DocumentNumberParsingException
     */
    public function parseDocumentNumber(string $documentNumber): DocumentNumber;

    /**
     * Format a parsed document number back into its string representation.
     */
    public function formatDocumentNumber(DocumentNumber|array $segments): string;
}
