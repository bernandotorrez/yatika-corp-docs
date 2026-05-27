<?php

use App\Models\Document;
use App\Models\User;
use App\Repositories\Interfaces\DocumentRepositoryInterface;
use App\Services\DocumentService;
use App\Services\Interfaces\NumberGeneratorServiceInterface;
use App\Services\Interfaces\RBACServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

uses(Tests\TestCase::class);

beforeEach(function () {
    $this->documentRepository = Mockery::mock(DocumentRepositoryInterface::class);
    $this->numberGeneratorService = Mockery::mock(NumberGeneratorServiceInterface::class);
    $this->rbacService = Mockery::mock(RBACServiceInterface::class);

    $this->service = new DocumentService(
        $this->documentRepository,
        $this->numberGeneratorService,
        $this->rbacService,
    );
});

describe('delete', function () {
    it('deletes file from MinIO and metadata from DB when document exists', function () {
        $document = new Document();
        $document->id = 1;
        $document->file_path = 'documents/YTKC/GE-DE-YTKC-001.pdf';

        $this->documentRepository
            ->shouldReceive('findById')
            ->with(1)
            ->andReturn($document);

        $fakeDisk = Mockery::mock(\Illuminate\Contracts\Filesystem\Filesystem::class);
        $fakeDisk->shouldReceive('delete')
            ->with('documents/YTKC/GE-DE-YTKC-001.pdf')
            ->once();

        Storage::shouldReceive('disk')
            ->with('minio')
            ->andReturn($fakeDisk);

        $this->documentRepository
            ->shouldReceive('delete')
            ->with(1)
            ->once()
            ->andReturn(true);

        $this->service->delete(1);
    });

    it('does nothing when document does not exist', function () {
        $this->documentRepository
            ->shouldReceive('findById')
            ->with(999)
            ->andReturn(null);

        $this->documentRepository
            ->shouldNotReceive('delete');

        $this->service->delete(999);
    });
});

describe('getById', function () {
    it('returns document when found', function () {
        $document = new Document();
        $document->id = 5;
        $document->document_number = 'GE-DE-YTKC-001';

        $this->documentRepository
            ->shouldReceive('findById')
            ->with(5)
            ->andReturn($document);

        $result = $this->service->getById(5);

        expect($result)->toBe($document);
        expect($result->document_number)->toBe('GE-DE-YTKC-001');
    });

    it('returns null when document not found', function () {
        $this->documentRepository
            ->shouldReceive('findById')
            ->with(999)
            ->andReturn(null);

        $result = $this->service->getById(999);

        expect($result)->toBeNull();
    });
});

describe('listForUser', function () {
    it('applies RBAC scoping by adding allowed_origin_codes to filters', function () {
        $user = new User();
        $user->id = 1;

        $this->rbacService
            ->shouldReceive('getVisibleOriginCodes')
            ->with($user)
            ->andReturn(['YTKC', 'NSTT']);

        $paginator = Mockery::mock(LengthAwarePaginator::class);

        $this->documentRepository
            ->shouldReceive('findByFilters')
            ->withArgs(function ($filters, $pagination) {
                return $filters['allowed_origin_codes'] === ['YTKC', 'NSTT']
                    && $filters['status'] === 'pending'
                    && $pagination['per_page'] === 10;
            })
            ->andReturn($paginator);

        $result = $this->service->listForUser(
            $user,
            ['status' => 'pending'],
            ['per_page' => 10, 'page' => 1]
        );

        expect($result)->toBe($paginator);
    });

    it('scopes results even when no other filters are provided', function () {
        $user = new User();
        $user->id = 2;

        $this->rbacService
            ->shouldReceive('getVisibleOriginCodes')
            ->with($user)
            ->andReturn(['PRSS']);

        $paginator = Mockery::mock(LengthAwarePaginator::class);

        $this->documentRepository
            ->shouldReceive('findByFilters')
            ->withArgs(function ($filters, $pagination) {
                return $filters === ['allowed_origin_codes' => ['PRSS']]
                    && $pagination === ['per_page' => 25, 'page' => 1];
            })
            ->andReturn($paginator);

        $result = $this->service->listForUser(
            $user,
            [],
            ['per_page' => 25, 'page' => 1]
        );

        expect($result)->toBe($paginator);
    });

    it('restricts to empty set when user has no visible origin codes', function () {
        $user = new User();
        $user->id = 3;

        $this->rbacService
            ->shouldReceive('getVisibleOriginCodes')
            ->with($user)
            ->andReturn([]);

        $paginator = Mockery::mock(LengthAwarePaginator::class);

        $this->documentRepository
            ->shouldReceive('findByFilters')
            ->withArgs(function ($filters, $pagination) {
                return $filters['allowed_origin_codes'] === [];
            })
            ->andReturn($paginator);

        $result = $this->service->listForUser(
            $user,
            [],
            ['per_page' => 10, 'page' => 1]
        );

        expect($result)->toBe($paginator);
    });
});
