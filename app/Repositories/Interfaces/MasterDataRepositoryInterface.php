<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;

interface MasterDataRepositoryInterface
{
    public function getAllDisciplineCodes(bool $activeOnly = true): Collection;
    public function getAllDocumentTypeCodes(bool $activeOnly = true): Collection;
    public function getAllSystemAreaCodes(bool $activeOnly = true): Collection;

    public function findDisciplineByCode(string $code): ?object;
    public function findDocumentTypeByCode(string $code): ?object;
    public function findSystemAreaByCode(string $code): ?object;

    public function createDisciplineCode(array $data): object;
    public function createDocumentTypeCode(array $data): object;
    public function createSystemAreaCode(array $data): object;

    public function updateDisciplineCode(int $id, array $data): object;
    public function updateDocumentTypeCode(int $id, array $data): object;
    public function updateSystemAreaCode(int $id, array $data): object;

    public function deleteDisciplineCode(int $id): bool;
    public function deleteDocumentTypeCode(int $id): bool;
    public function deleteSystemAreaCode(int $id): bool;

    public function isDisciplineCodeValid(string $code): bool;
    public function isDocumentTypeCodeValid(string $code): bool;
    public function isSystemAreaCodeValid(string $code): bool;
}
