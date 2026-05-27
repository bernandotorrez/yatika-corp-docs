<?php

namespace App\Services\Interfaces;

use Illuminate\Support\Collection;

interface MasterDataServiceInterface
{
    // Discipline Codes
    public function getAllDisciplineCodes(bool $activeOnly = true): Collection;
    public function createDisciplineCode(string $code, string $description): object;
    public function updateDisciplineCode(int $id, array $data): object;
    public function deleteDisciplineCode(int $id): void;
    public function toggleDisciplineCode(int $id): object;

    // Document Type Codes
    public function getAllDocumentTypeCodes(bool $activeOnly = true): Collection;
    public function createDocumentTypeCode(string $code, string $description): object;
    public function updateDocumentTypeCode(int $id, array $data): object;
    public function deleteDocumentTypeCode(int $id): void;
    public function toggleDocumentTypeCode(int $id): object;

    // System Area Codes
    public function getAllSystemAreaCodes(bool $activeOnly = true): Collection;
    public function createSystemAreaCode(string $code, string $description, ?string $category = null): object;
    public function updateSystemAreaCode(int $id, array $data): object;
    public function deleteSystemAreaCode(int $id): void;
    public function toggleSystemAreaCode(int $id): object;
}
