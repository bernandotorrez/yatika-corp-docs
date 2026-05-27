<?php

use App\Models\Document;
use App\Models\User;
use App\Models\Company;
use App\Models\Role;
use App\Repositories\DocumentRepository;
use App\Services\RBACService;
use App\Services\SearchService;
use App\ValueObjects\PaginatedResult;
use App\ValueObjects\PaginationParams;
use App\ValueObjects\SearchFilters;

uses(Tests\TestCase::class);
uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->documentRepository = new DocumentRepository();
    $this->rbacService = app(\App\Services\Interfaces\RBACServiceInterface::class);
    $this->searchService = new SearchService($this->documentRepository, $this->rbacService);
});

describe('SearchFilters', function () {
    it('validates date range rejects start after end', function () {
        expect(fn () => new SearchFilters(dateFrom: '2024-06-01', dateTo: '2024-01-01'))
            ->toThrow(InvalidArgumentException::class, 'Start date must not be after end date.');
    });

    it('allows valid date range', function () {
        $filters = new SearchFilters(dateFrom: '2024-01-01', dateTo: '2024-06-01');
        expect($filters->dateFrom)->toBe('2024-01-01');
        expect($filters->dateTo)->toBe('2024-06-01');
    });

    it('allows same start and end date', function () {
        $filters = new SearchFilters(dateFrom: '2024-03-15', dateTo: '2024-03-15');
        expect($filters->dateFrom)->toBe('2024-03-15');
    });

    it('reports active filters correctly', function () {
        $empty = new SearchFilters();
        expect($empty->hasActiveFilters())->toBeFalse();

        $active = new SearchFilters(disciplineCode: 'GE');
        expect($active->hasActiveFilters())->toBeTrue();
    });

    it('creates from array with RBAC origin codes', function () {
        $filters = SearchFilters::fromArray(
            ['discipline_code' => 'ME', 'status' => 'pending'],
            ['YTKC', 'NSTT']
        );
        expect($filters->disciplineCode)->toBe('ME');
        expect($filters->status)->toBe('pending');
        expect($filters->allowedOriginCodes)->toBe(['YTKC', 'NSTT']);
    });
});

describe('PaginationParams', function () {
    it('uses defaults when no params given', function () {
        $p = new PaginationParams();
        expect($p->page)->toBe(1);
        expect($p->perPage)->toBe(10);
    });

    it('clamps page to minimum 1', function () {
        $p = new PaginationParams(0, 10);
        expect($p->page)->toBe(1);

        $p2 = new PaginationParams(-5, 10);
        expect($p2->page)->toBe(1);
    });

    it('defaults perPage to 10 for invalid values', function () {
        $p = new PaginationParams(1, 15);
        expect($p->perPage)->toBe(10);

        $p2 = new PaginationParams(1, 200);
        expect($p2->perPage)->toBe(10);
    });

    it('accepts valid perPage values', function () {
        foreach ([10, 25, 50, 100] as $valid) {
            $p = new PaginationParams(1, $valid);
            expect($p->perPage)->toBe($valid);
        }
    });

    it('creates from array', function () {
        $p = PaginationParams::fromArray(['page' => '3', 'per_page' => '50']);
        expect($p->page)->toBe(3);
        expect($p->perPage)->toBe(50);
    });
});

describe('PaginatedResult', function () {
    it('calculates total pages correctly', function () {
        $result = new PaginatedResult(
            items: collect([1, 2, 3]),
            totalCount: 25,
            currentPage: 1,
            perPage: 10,
        );
        expect($result->totalPages)->toBe(3);
        expect($result->totalCount)->toBe(25);
    });

    it('handles exact division', function () {
        $result = new PaginatedResult(
            items: collect(),
            totalCount: 20,
            currentPage: 1,
            perPage: 10,
        );
        expect($result->totalPages)->toBe(2);
    });

    it('handles zero results', function () {
        $result = new PaginatedResult(
            items: collect(),
            totalCount: 0,
            currentPage: 1,
            perPage: 10,
        );
        expect($result->totalPages)->toBe(0);
    });

    it('converts to array', function () {
        $result = new PaginatedResult(
            items: collect(['a', 'b']),
            totalCount: 15,
            currentPage: 2,
            perPage: 10,
        );
        $arr = $result->toArray();
        expect($arr['total_count'])->toBe(15);
        expect($arr['total_pages'])->toBe(2);
        expect($arr['current_page'])->toBe(2);
        expect($arr['per_page'])->toBe(10);
    });
});

describe('SearchService with database', function () {
    it('filters by discipline_code', function () {
        $company = Company::create(['origin_code' => 'YTKC', 'legal_name' => 'Yatika Corp', 'status' => 'active']);
        $user = User::factory()->create();

        Document::create([
            'document_number' => 'GE-DE-YTKC-001',
            'document_category' => 'general',
            'discipline_code' => 'GE',
            'document_type_code' => 'DE',
            'origin_code' => 'YTKC',
            'sequence_number' => '001',
            'title' => 'Test Doc 1',
            'file_path' => 'docs/test1.pdf',
            'file_mime_type' => 'application/pdf',
            'file_size_bytes' => 1024,
            'status' => 'pending',
            'uploaded_by' => $user->id,
            'uploaded_at' => now(),
        ]);

        Document::create([
            'document_number' => 'ME-DE-YTKC-001',
            'document_category' => 'general',
            'discipline_code' => 'ME',
            'document_type_code' => 'DE',
            'origin_code' => 'YTKC',
            'sequence_number' => '001',
            'title' => 'Test Doc 2',
            'file_path' => 'docs/test2.pdf',
            'file_mime_type' => 'application/pdf',
            'file_size_bytes' => 2048,
            'status' => 'pending',
            'uploaded_by' => $user->id,
            'uploaded_at' => now(),
        ]);

        $results = $this->searchService->search(
            ['discipline_code' => 'GE'],
            ['page' => 1, 'per_page' => 10]
        );

        expect($results->total())->toBe(1);
        expect($results->items()[0]->discipline_code)->toBe('GE');
    });

    it('applies AND logic across multiple filters', function () {
        $company = Company::create(['origin_code' => 'YTKC', 'legal_name' => 'Yatika Corp', 'status' => 'active']);
        $user = User::factory()->create();

        Document::create([
            'document_number' => 'GE-DE-YTKC-001',
            'document_category' => 'general',
            'discipline_code' => 'GE',
            'document_type_code' => 'DE',
            'origin_code' => 'YTKC',
            'sequence_number' => '001',
            'title' => 'Approved Doc',
            'file_path' => 'docs/test1.pdf',
            'file_mime_type' => 'application/pdf',
            'file_size_bytes' => 1024,
            'status' => 'approved',
            'uploaded_by' => $user->id,
            'uploaded_at' => now(),
        ]);

        Document::create([
            'document_number' => 'GE-DE-YTKC-002',
            'document_category' => 'general',
            'discipline_code' => 'GE',
            'document_type_code' => 'DE',
            'origin_code' => 'YTKC',
            'sequence_number' => '002',
            'title' => 'Pending Doc',
            'file_path' => 'docs/test2.pdf',
            'file_mime_type' => 'application/pdf',
            'file_size_bytes' => 2048,
            'status' => 'pending',
            'uploaded_by' => $user->id,
            'uploaded_at' => now(),
        ]);

        // Filter by discipline AND status - should only get the approved one
        $results = $this->searchService->search(
            ['discipline_code' => 'GE', 'status' => 'approved'],
            ['page' => 1, 'per_page' => 10]
        );

        expect($results->total())->toBe(1);
        expect($results->items()[0]->status)->toBe('approved');
    });

    it('paginates results correctly', function () {
        $company = Company::create(['origin_code' => 'YTKC', 'legal_name' => 'Yatika Corp', 'status' => 'active']);
        $user = User::factory()->create();

        for ($i = 1; $i <= 15; $i++) {
            Document::create([
                'document_number' => "GE-DE-YTKC-" . str_pad($i, 3, '0', STR_PAD_LEFT),
                'document_category' => 'general',
                'discipline_code' => 'GE',
                'document_type_code' => 'DE',
                'origin_code' => 'YTKC',
                'sequence_number' => str_pad($i, 3, '0', STR_PAD_LEFT),
                'title' => "Test Doc {$i}",
                'file_path' => "docs/test{$i}.pdf",
                'file_mime_type' => 'application/pdf',
                'file_size_bytes' => 1024,
                'status' => 'pending',
                'uploaded_by' => $user->id,
                'uploaded_at' => now()->subMinutes($i),
            ]);
        }

        $results = $this->searchService->search(
            [],
            ['page' => 1, 'per_page' => 10]
        );

        expect($results->total())->toBe(15);
        expect($results->count())->toBe(10);
        expect($results->lastPage())->toBe(2);
        expect($results->currentPage())->toBe(1);
    });
});
