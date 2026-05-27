<?php

namespace App\Repositories;

use App\Models\DisciplineCode;
use App\Models\DocumentTypeCode;
use App\Models\SystemAreaCode;
use App\Repositories\Interfaces\MasterDataRepositoryInterface;
use Illuminate\Support\Collection;

class MasterDataRepository implements MasterDataRepositoryInterface
{
    // ─── Discipline Codes ───────────────────────────────────────────────

    public function getAllDisciplineCodes(bool $activeOnly = true): Collection
    {
        $query = DisciplineCode::query();
        if ($activeOnly) {
            $query->active();
        }
        return $query->orderBy('code')->get();
    }

    public function findDisciplineByCode(string $code): ?object
    {
        return DisciplineCode::where('code', strtoupper($code))->first();
    }

    public function createDisciplineCode(array $data): object
    {
        $data['code'] = strtoupper($data['code']);
        return DisciplineCode::create($data);
    }

    public function updateDisciplineCode(int $id, array $data): object
    {
        $record = DisciplineCode::findOrFail($id);
        if (isset($data['code'])) {
            $data['code'] = strtoupper($data['code']);
        }
        $record->update($data);
        return $record->fresh();
    }

    public function deleteDisciplineCode(int $id): bool
    {
        return DisciplineCode::findOrFail($id)->delete();
    }

    public function isDisciplineCodeValid(string $code): bool
    {
        return DisciplineCode::where('code', strtoupper($code))->where('is_active', true)->exists();
    }

    // ─── Document Type Codes ────────────────────────────────────────────

    public function getAllDocumentTypeCodes(bool $activeOnly = true): Collection
    {
        $query = DocumentTypeCode::query();
        if ($activeOnly) {
            $query->active();
        }
        return $query->orderBy('code')->get();
    }

    public function findDocumentTypeByCode(string $code): ?object
    {
        return DocumentTypeCode::where('code', strtoupper($code))->first();
    }

    public function createDocumentTypeCode(array $data): object
    {
        $data['code'] = strtoupper($data['code']);
        return DocumentTypeCode::create($data);
    }

    public function updateDocumentTypeCode(int $id, array $data): object
    {
        $record = DocumentTypeCode::findOrFail($id);
        if (isset($data['code'])) {
            $data['code'] = strtoupper($data['code']);
        }
        $record->update($data);
        return $record->fresh();
    }

    public function deleteDocumentTypeCode(int $id): bool
    {
        return DocumentTypeCode::findOrFail($id)->delete();
    }

    public function isDocumentTypeCodeValid(string $code): bool
    {
        return DocumentTypeCode::where('code', strtoupper($code))->where('is_active', true)->exists();
    }

    // ─── System Area Codes ──────────────────────────────────────────────

    public function getAllSystemAreaCodes(bool $activeOnly = true): Collection
    {
        $query = SystemAreaCode::query();
        if ($activeOnly) {
            $query->active();
        }
        return $query->orderBy('code')->get();
    }

    public function findSystemAreaByCode(string $code): ?object
    {
        return SystemAreaCode::where('code', $code)->first();
    }

    public function createSystemAreaCode(array $data): object
    {
        return SystemAreaCode::create($data);
    }

    public function updateSystemAreaCode(int $id, array $data): object
    {
        $record = SystemAreaCode::findOrFail($id);
        $record->update($data);
        return $record->fresh();
    }

    public function deleteSystemAreaCode(int $id): bool
    {
        return SystemAreaCode::findOrFail($id)->delete();
    }

    public function isSystemAreaCodeValid(string $code): bool
    {
        return SystemAreaCode::where('code', $code)->where('is_active', true)->exists();
    }
}
