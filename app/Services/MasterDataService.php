<?php

namespace App\Services;

use App\Models\DisciplineCode;
use App\Models\DocumentTypeCode;
use App\Models\SystemAreaCode;
use App\Repositories\Interfaces\MasterDataRepositoryInterface;
use App\Services\Interfaces\MasterDataServiceInterface;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class MasterDataService implements MasterDataServiceInterface
{
    public function __construct(
        private readonly MasterDataRepositoryInterface $repository
    ) {}

    // ─── Discipline Codes ───────────────────────────────────────────────

    public function getAllDisciplineCodes(bool $activeOnly = true): Collection
    {
        return $this->repository->getAllDisciplineCodes($activeOnly);
    }

    public function createDisciplineCode(string $code, string $description): object
    {
        $code = strtoupper(trim($code));

        if (!preg_match('/^[A-Z]{2,4}$/', $code)) {
            throw new InvalidArgumentException('Kode disiplin harus 2-4 huruf kapital.');
        }

        if ($this->repository->findDisciplineByCode($code)) {
            throw new InvalidArgumentException("Kode disiplin '{$code}' sudah ada.");
        }

        return $this->repository->createDisciplineCode([
            'code' => $code,
            'description' => $description,
            'is_active' => true,
        ]);
    }

    public function updateDisciplineCode(int $id, array $data): object
    {
        if (isset($data['code'])) {
            $data['code'] = strtoupper(trim($data['code']));
            if (!preg_match('/^[A-Z]{2,4}$/', $data['code'])) {
                throw new InvalidArgumentException('Kode disiplin harus 2-4 huruf kapital.');
            }
            $existing = $this->repository->findDisciplineByCode($data['code']);
            if ($existing && $existing->id !== $id) {
                throw new InvalidArgumentException("Kode disiplin '{$data['code']}' sudah digunakan.");
            }
        }

        return $this->repository->updateDisciplineCode($id, $data);
    }

    public function deleteDisciplineCode(int $id): void
    {
        $record = DisciplineCode::findOrFail($id);

        if ($record->documents()->exists()) {
            throw new InvalidArgumentException('Tidak dapat menghapus kode yang masih digunakan oleh dokumen.');
        }

        $this->repository->deleteDisciplineCode($id);
    }

    public function toggleDisciplineCode(int $id): object
    {
        $record = DisciplineCode::findOrFail($id);
        return $this->repository->updateDisciplineCode($id, ['is_active' => !$record->is_active]);
    }

    // ─── Document Type Codes ────────────────────────────────────────────

    public function getAllDocumentTypeCodes(bool $activeOnly = true): Collection
    {
        return $this->repository->getAllDocumentTypeCodes($activeOnly);
    }

    public function createDocumentTypeCode(string $code, string $description): object
    {
        $code = strtoupper(trim($code));

        if (!preg_match('/^[A-Z]{2,4}$/', $code)) {
            throw new InvalidArgumentException('Kode tipe dokumen harus 2-4 huruf kapital.');
        }

        if ($this->repository->findDocumentTypeByCode($code)) {
            throw new InvalidArgumentException("Kode tipe dokumen '{$code}' sudah ada.");
        }

        return $this->repository->createDocumentTypeCode([
            'code' => $code,
            'description' => $description,
            'is_active' => true,
        ]);
    }

    public function updateDocumentTypeCode(int $id, array $data): object
    {
        if (isset($data['code'])) {
            $data['code'] = strtoupper(trim($data['code']));
            if (!preg_match('/^[A-Z]{2,4}$/', $data['code'])) {
                throw new InvalidArgumentException('Kode tipe dokumen harus 2-4 huruf kapital.');
            }
            $existing = $this->repository->findDocumentTypeByCode($data['code']);
            if ($existing && $existing->id !== $id) {
                throw new InvalidArgumentException("Kode tipe dokumen '{$data['code']}' sudah digunakan.");
            }
        }

        return $this->repository->updateDocumentTypeCode($id, $data);
    }

    public function deleteDocumentTypeCode(int $id): void
    {
        $record = DocumentTypeCode::findOrFail($id);

        if ($record->documents()->exists()) {
            throw new InvalidArgumentException('Tidak dapat menghapus kode yang masih digunakan oleh dokumen.');
        }

        $this->repository->deleteDocumentTypeCode($id);
    }

    public function toggleDocumentTypeCode(int $id): object
    {
        $record = DocumentTypeCode::findOrFail($id);
        return $this->repository->updateDocumentTypeCode($id, ['is_active' => !$record->is_active]);
    }

    // ─── System Area Codes ──────────────────────────────────────────────

    public function getAllSystemAreaCodes(bool $activeOnly = true): Collection
    {
        return $this->repository->getAllSystemAreaCodes($activeOnly);
    }

    public function createSystemAreaCode(string $code, string $description, ?string $category = null): object
    {
        $code = trim($code);

        if (!preg_match('/^\d{4}$/', $code)) {
            throw new InvalidArgumentException('Kode sistem/area harus 4 digit angka.');
        }

        if ($this->repository->findSystemAreaByCode($code)) {
            throw new InvalidArgumentException("Kode sistem/area '{$code}' sudah ada.");
        }

        return $this->repository->createSystemAreaCode([
            'code' => $code,
            'description' => $description,
            'category' => $category,
            'is_active' => true,
        ]);
    }

    public function updateSystemAreaCode(int $id, array $data): object
    {
        if (isset($data['code'])) {
            $data['code'] = trim($data['code']);
            if (!preg_match('/^\d{4}$/', $data['code'])) {
                throw new InvalidArgumentException('Kode sistem/area harus 4 digit angka.');
            }
            $existing = $this->repository->findSystemAreaByCode($data['code']);
            if ($existing && $existing->id !== $id) {
                throw new InvalidArgumentException("Kode sistem/area '{$data['code']}' sudah digunakan.");
            }
        }

        return $this->repository->updateSystemAreaCode($id, $data);
    }

    public function deleteSystemAreaCode(int $id): void
    {
        $record = SystemAreaCode::findOrFail($id);

        if ($record->documents()->exists()) {
            throw new InvalidArgumentException('Tidak dapat menghapus kode yang masih digunakan oleh dokumen.');
        }

        $this->repository->deleteSystemAreaCode($id);
    }

    public function toggleSystemAreaCode(int $id): object
    {
        $record = SystemAreaCode::findOrFail($id);
        return $this->repository->updateSystemAreaCode($id, ['is_active' => !$record->is_active]);
    }
}
