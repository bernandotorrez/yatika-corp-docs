<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidOriginCodeException;
use App\Exceptions\MaxSubsidiariesReachedException;
use App\Http\Requests\StoreCompanyRequest;
use App\Models\Company;
use App\Services\AuditLogService;
use App\Services\Interfaces\CompanyServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class CompanyController extends Controller
{
    public function __construct(
        private readonly CompanyServiceInterface $companyService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function index(Request $request): JsonResponse|View
    {
        if ($request->expectsJson()) {
            return response()->json(Company::all());
        }

        return view('companies.index', [
            'companies' => Company::all(),
        ]);
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        try {
            $company = $this->companyService->register($request->origin_code, $request->legal_name);
            $this->auditLogService->logCreate('Company', $company->id, "Registered company {$company->origin_code} - {$company->legal_name}", [
                'origin_code' => $company->origin_code,
                'legal_name' => $company->legal_name,
            ]);
            return response()->json($company, 201);
        } catch (MaxSubsidiariesReachedException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (InvalidOriginCodeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $company = Company::findOrFail($id);
        $company->update($request->only(['name', 'origin_code']));

        return response()->json($company);
    }

    public function deactivate(int $id): JsonResponse
    {
        try {
            $company = Company::findOrFail($id);
            $this->companyService->deactivate($id);
            $this->auditLogService->log('deactivate', 'Company', $id, "Deactivated company {$company->origin_code}", ['status' => 'active'], ['status' => 'inactive']);
            return response()->json(['message' => 'Company deactivated successfully.']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
