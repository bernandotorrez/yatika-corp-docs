<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Services\Interfaces\SearchServiceInterface;
use Illuminate\Http\JsonResponse;

class SearchController extends Controller
{
    public function __construct(
        private readonly SearchServiceInterface $searchService
    ) {}

    /**
     * Search documents with filters and pagination.
     */
    public function search(SearchRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $filters = array_filter([
            'discipline_code' => $validated['discipline_code'] ?? null,
            'document_type_code' => $validated['document_type_code'] ?? null,
            'origin_code' => $validated['origin_code'] ?? null,
            'date_from' => $validated['date_from'] ?? null,
            'date_to' => $validated['date_to'] ?? null,
            'status' => $validated['status'] ?? null,
            'uploaded_by' => $validated['uploader'] ?? null,
        ], fn ($value) => $value !== null);

        $pagination = [
            'page' => $validated['page'] ?? 1,
            'per_page' => $validated['per_page'] ?? 15,
        ];

        $results = $this->searchService->search($filters, $pagination);

        $totalPages = $results->lastPage();
        $message = $results->isEmpty()
            ? 'No documents found matching the criteria.'
            : null;

        $response = [
            'data' => $results->items(),
            'meta' => [
                'total_count' => $results->total(),
                'total_pages' => $totalPages,
                'current_page' => $results->currentPage(),
                'per_page' => $results->perPage(),
            ],
        ];

        if ($message) {
            $response['message'] = $message;
        }

        return response()->json($response);
    }
}
