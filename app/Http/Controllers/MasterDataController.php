<?php

namespace App\Http\Controllers;

use App\Services\AuditLogService;
use App\Services\Interfaces\MasterDataServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class MasterDataController extends Controller
{
    public function __construct(
        private readonly MasterDataServiceInterface $masterDataService,
        private readonly AuditLogService $auditLogService,
    ) {}

    // ─── Discipline Codes ───────────────────────────────────────────────

    public function disciplineCodes(Request $request): JsonResponse
    {
        $activeOnly = $request->query('all') !== '1';
        return response()->json($this->masterDataService->getAllDisciplineCodes($activeOnly));
    }

    public function storeDisciplineCode(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|max:4',
            'description' => 'required|string|max:255',
        ]);

        try {
            $record = $this->masterDataService->createDisciplineCode($request->code, $request->description);
            $this->auditLogService->logCreate('DisciplineCode', $record->id, "Created discipline code {$record->code}", ['code' => $record->code, 'description' => $record->description]);
            return response()->json($record, 201);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function updateDisciplineCode(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'code' => 'sometimes|string|max:4',
            'description' => 'sometimes|string|max:255',
        ]);

        try {
            $record = $this->masterDataService->updateDisciplineCode($id, $request->only(['code', 'description']));
            return response()->json($record);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function destroyDisciplineCode(int $id): JsonResponse
    {
        try {
            $record = \App\Models\DisciplineCode::findOrFail($id);
            $this->masterDataService->deleteDisciplineCode($id);
            $this->auditLogService->logDelete('DisciplineCode', $id, "Deleted discipline code {$record->code}", ['code' => $record->code]);
            return response()->json(['message' => 'Kode disiplin berhasil dihapus.']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function toggleDisciplineCode(int $id): JsonResponse
    {
        $record = $this->masterDataService->toggleDisciplineCode($id);
        return response()->json($record);
    }

    // ─── Document Type Codes ────────────────────────────────────────────

    public function documentTypeCodes(Request $request): JsonResponse
    {
        $activeOnly = $request->query('all') !== '1';
        return response()->json($this->masterDataService->getAllDocumentTypeCodes($activeOnly));
    }

    public function storeDocumentTypeCode(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|max:4',
            'description' => 'required|string|max:255',
        ]);

        try {
            $record = $this->masterDataService->createDocumentTypeCode($request->code, $request->description);
            $this->auditLogService->logCreate('DocumentTypeCode', $record->id, "Created document type code {$record->code}", ['code' => $record->code, 'description' => $record->description]);
            return response()->json($record, 201);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function updateDocumentTypeCode(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'code' => 'sometimes|string|max:4',
            'description' => 'sometimes|string|max:255',
        ]);

        try {
            $record = $this->masterDataService->updateDocumentTypeCode($id, $request->only(['code', 'description']));
            return response()->json($record);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function destroyDocumentTypeCode(int $id): JsonResponse
    {
        try {
            $record = \App\Models\DocumentTypeCode::findOrFail($id);
            $this->masterDataService->deleteDocumentTypeCode($id);
            $this->auditLogService->logDelete('DocumentTypeCode', $id, "Deleted document type code {$record->code}", ['code' => $record->code]);
            return response()->json(['message' => 'Kode tipe dokumen berhasil dihapus.']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function toggleDocumentTypeCode(int $id): JsonResponse
    {
        $record = $this->masterDataService->toggleDocumentTypeCode($id);
        return response()->json($record);
    }

    // ─── System Area Codes ──────────────────────────────────────────────

    public function systemAreaCodes(Request $request): JsonResponse
    {
        $activeOnly = $request->query('all') !== '1';
        return response()->json($this->masterDataService->getAllSystemAreaCodes($activeOnly));
    }

    public function storeSystemAreaCode(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|max:10',
            'description' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
        ]);

        try {
            $record = $this->masterDataService->createSystemAreaCode($request->code, $request->description, $request->category);
            $this->auditLogService->logCreate('SystemAreaCode', $record->id, "Created system area code {$record->code}", ['code' => $record->code, 'description' => $record->description, 'category' => $record->category]);
            return response()->json($record, 201);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function updateSystemAreaCode(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'code' => 'sometimes|string|max:10',
            'description' => 'sometimes|string|max:255',
            'category' => 'nullable|string|max:100',
        ]);

        try {
            $record = $this->masterDataService->updateSystemAreaCode($id, $request->only(['code', 'description', 'category']));
            return response()->json($record);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function destroySystemAreaCode(int $id): JsonResponse
    {
        try {
            $this->masterDataService->deleteSystemAreaCode($id);
            return response()->json(['message' => 'Kode sistem/area berhasil dihapus.']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function toggleSystemAreaCode(int $id): JsonResponse
    {
        $record = $this->masterDataService->toggleSystemAreaCode($id);
        return response()->json($record);
    }
}
