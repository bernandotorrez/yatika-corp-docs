# Design Document: Document Management System

## Overview

The Document Management System (DMS) is a Laravel-based web application that provides centralized document management for PT Yatika Corporindo Tama (Yatika Corp) and all its subsidiaries. The system handles automatic document numbering (both general 4-segment and technical 6-segment formats), file storage via MinIO, approval workflows, role-based access control scoped by Origin_Code, AI-assisted classification, and a responsive AJAX-driven user interface.

The architecture follows the Repository Service Pattern, ensuring separation of concerns between Controllers (HTTP layer), Services (business logic), and Repositories (data access). All file operations target MinIO/S3-compatible storage while metadata resides in a relational database (MySQL). The AI classification feature integrates with ai.sumopod.com using GuzzleHttp.

## Architecture

```mermaid
graph TB
    subgraph "Presentation Layer"
        UI[Blade Views + jQuery/AJAX]
        SA[SweetAlert2 Notifications]
    end

    subgraph "HTTP Layer"
        MW[Middleware: Auth, CSRF, Throttle, RBAC]
        FR[Form Requests: Validation]
        CT[Controllers]
    end

    subgraph "Business Logic Layer"
        DS[DocumentService]
        NS[NumberGeneratorService]
        AS[ApprovalService]
        SS[SearchService]
        AIS[AIClassificationService]
        RS[RBACService]
        CS[CompanyService]
    end

    subgraph "Data Access Layer"
        DR[DocumentRepository]
        NR[NumberSequenceRepository]
        AR[ApprovalRepository]
        UR[UserRepository]
        CR[CompanyRepository]
        RR[RoleRepository]
    end

    subgraph "External Services"
        MINIO[(MinIO / S3 Storage)]
        DB[(MySQL Database)]
        AI[ai.sumopod.com API]
    end

    UI --> MW --> FR --> CT
    CT --> DS & NS & AS & SS & AIS & RS & CS
    DS --> DR
    NS --> NR
    AS --> AR
    RS --> RR & UR
    CS --> CR
    SS --> DR
    DR & NR & AR & UR & CR & RR --> DB
    DS --> MINIO
    AIS --> AI
    SA -.-> UI
```

### Key Architectural Decisions

1. **Repository Service Pattern**: Chosen per project requirements. Controllers handle HTTP concerns only, Services contain business logic, Repositories encapsulate all Eloquent queries. This enables unit testing with mock repositories.

2. **MinIO for file storage**: S3-compatible object storage, decoupled from the database. Laravel's filesystem abstraction (`Storage::disk('minio')`) provides a clean interface.

3. **Database-level locking for sequence generation**: Pessimistic locking (`lockForUpdate()`) on the sequence counter table prevents duplicate numbers under concurrent access.

4. **AJAX-first UI**: All state-changing operations use jQuery AJAX calls. SweetAlert2 provides consistent notification UX. No full page reloads for CRUD operations.

5. **AI as optional enhancement**: The AI classification service operates as a non-blocking suggestion mechanism. Failures gracefully fall back to manual classification.

## Components and Interfaces

### Controllers

| Controller | Responsibility |
|---|---|
| `DocumentController` | Document CRUD, upload, download |
| `ApprovalController` | Approve/reject workflow |
| `SearchController` | Search and filtering endpoints |
| `RoleController` | RBAC role management |
| `CompanyController` | Subsidiary registry management |
| `AuthController` | Authentication with throttling |

### Services

| Service | Interface Methods |
|---|---|
| `NumberGeneratorService` | `generateGeneralNumber(discipline, type, origin): string`<br>`generateTechnicalNumber(project, discipline, type, area, origin): string`<br>`parseDocumentNumber(string): DocumentNumber`<br>`formatDocumentNumber(DocumentNumber): string` |
| `DocumentService` | `upload(file, metadata): Document`<br>`delete(documentId): void`<br>`getById(documentId): Document`<br>`listForUser(user, filters, pagination): PaginatedResult` |
| `ApprovalService` | `approve(documentId, approverId): void`<br>`reject(documentId, approverId, reason): void`<br>`getPendingQueue(approverId): Collection` |
| `SearchService` | `search(filters: SearchFilters, pagination: PaginationParams): PaginatedResult` |
| `AIClassificationService` | `classify(fileContent): ClassificationSuggestion`<br>`extractMetadata(fileContent): MetadataExtraction` |
| `RBACService` | `checkPermission(user, action, resource): bool`<br>`getUserPermissions(user): PermissionSet`<br>`getVisibleOriginCodes(user): array` |
| `CompanyService` | `register(originCode, name): Company`<br>`deactivate(companyId): void`<br>`isActive(originCode): bool` |

### Repositories

| Repository | Key Methods |
|---|---|
| `DocumentRepository` | `create(data)`, `findById(id)`, `findByFilters(filters, pagination)`, `delete(id)` |
| `NumberSequenceRepository` | `getNextNumber(scope, discipline)`, `getCurrentMax(scope, discipline)` |
| `ApprovalRepository` | `getPendingDocuments(originCodes)`, `recordApproval(data)`, `recordRejection(data)` |
| `RoleRepository` | `findByUser(userId)`, `create(data)`, `update(id, data)`, `delete(id)`, `hasAssignedUsers(id)` |
| `CompanyRepository` | `findByOriginCode(code)`, `getActive()`, `create(data)`, `deactivate(id)` |
| `UserRepository` | `findById(id)`, `findByOriginCode(code)` |

### Form Requests

| Request | Validation |
|---|---|
| `StoreDocumentRequest` | File MIME type, file size, required metadata fields |
| `ApproveDocumentRequest` | Document exists, user is approver |
| `RejectDocumentRequest` | Reason length 10-500 chars |
| `StoreRoleRequest` | Role name, permissions array, Origin_Code scope |
| `SearchRequest` | Date range validity, valid filter codes |
| `StoreCompanyRequest` | Origin_Code format (2-4 uppercase), unique, name required |

## Data Models

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        timestamp created_at
        timestamp updated_at
    }

    companies {
        bigint id PK
        string origin_code UK "2-4 uppercase letters"
        string legal_name
        enum status "active, inactive"
        timestamp created_at
        timestamp updated_at
    }

    projects {
        bigint id PK
        string code UK "Project code e.g. RKEF"
        string name
        bigint company_id FK
        timestamp created_at
        timestamp updated_at
    }

    roles {
        bigint id PK
        string name
        boolean is_system "Cannot delete if true"
        json permissions "Per-action per-origin_code"
        timestamp created_at
        timestamp updated_at
    }

    role_user {
        bigint user_id FK
        bigint role_id FK
        bigint company_id FK "Origin_Code scope"
    }

    documents {
        bigint id PK
        string document_number UK
        enum document_category "general, technical"
        string discipline_code
        string document_type_code
        string origin_code
        string project_code "nullable, for technical"
        string system_area_code "nullable, for technical"
        string sequence_number "3-digit zero-padded"
        string title
        string file_path "MinIO object key"
        string file_mime_type
        bigint file_size_bytes
        enum status "pending, approved"
        bigint uploaded_by FK
        timestamp uploaded_at
        timestamp created_at
        timestamp updated_at
    }

    approvals {
        bigint id PK
        bigint document_id FK
        bigint approver_id FK
        enum action "approved, rejected"
        text rejection_reason "nullable"
        timestamp actioned_at
    }

    number_sequences {
        bigint id PK
        string scope_key UK "e.g. GE or RKEF-PE"
        string discipline_code
        string origin_code
        int current_number "1-999"
        timestamp updated_at
    }

    ai_classifications {
        bigint id PK
        bigint document_id FK
        string suggested_discipline
        string suggested_type
        json extracted_metadata
        enum user_action "accepted, overridden, discarded"
        timestamp created_at
    }

    users ||--o{ role_user : "has roles"
    roles ||--o{ role_user : "assigned to"
    companies ||--o{ role_user : "scoped to"
    companies ||--o{ projects : "owns"
    companies ||--o{ documents : "origin"
    users ||--o{ documents : "uploads"
    documents ||--o{ approvals : "has"
    users ||--o{ approvals : "approves"
    documents ||--o| ai_classifications : "classified by"
```

### Key Model Relationships

- `User` → `belongsToMany(Role::class)` via `role_user`
- `Document` → `belongsTo(User::class, 'uploaded_by')`
- `Document` → `belongsTo(Company::class, 'origin_code', 'origin_code')`
- `Document` → `hasMany(Approval::class)`
- `Company` → `hasMany(Document::class, 'origin_code', 'origin_code')`
- `Role` → `belongsToMany(User::class)` via `role_user`


## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system—essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: General Document Number Format Correctness

*For any* valid combination of Discipline_Code (from 18 defined codes), Document_Type_Code (from 32 defined codes), and Origin_Code (from registered companies), the Document_Number_Generator SHALL produce a string matching the pattern `[A-Z]{2}-[A-Z]{2}-[A-Z]{2,4}-\d{3}` with segments corresponding exactly to the input codes.

**Validates: Requirements 1.1**

### Property 2: Technical Document Number Format Correctness

*For any* valid combination of Project code, Discipline_Code, Document_Type_Code, System_Area_Code, and Origin_Code, the Document_Number_Generator SHALL produce a string matching the 6-segment hyphenated pattern with segments corresponding exactly to the input codes.

**Validates: Requirements 2.1**

### Property 3: Sequential Number Uniqueness Per Scope

*For any* sequence of N document number generations within the same scope (Discipline_Code for general, or Project+Discipline_Code for technical) and same Origin_Code, the assigned sequence numbers SHALL be strictly incrementing integers from the starting point with no duplicates or gaps.

**Validates: Requirements 1.2, 2.2, 12.6**

### Property 4: Segment Code Validation

*For any* string submitted as a Discipline_Code, Document_Type_Code, Origin_Code, Project code, or System_Area_Code, the validation function SHALL accept the string if and only if it belongs to the corresponding defined set of valid codes.

**Validates: Requirements 1.3, 1.4, 1.5, 2.3, 2.4**

### Property 5: Validation Error Segment Identification

*For any* document number submission containing exactly one invalid segment, the validation error response SHALL correctly identify the invalid segment by position and name.

**Validates: Requirements 1.7, 2.5**

### Property 6: File Upload Validation

*For any* file with a given MIME type and size, the Upload_Handler validation function SHALL accept the file if and only if its MIME type is in the allowlist (PDF, DOC, DOCX, JPG, PNG) AND its size is at most 50 MB.

**Validates: Requirements 3.4, 3.8**

### Property 7: Approval Queue Ordering

*For any* set of pending documents visible to an approver, the review queue SHALL be ordered by upload date ascending (oldest first).

**Validates: Requirements 4.1**

### Property 8: Rejection Reason Validation

*For any* string submitted as a rejection reason, the system SHALL accept it if and only if its length is between 10 and 500 characters inclusive.

**Validates: Requirements 4.7**

### Property 9: RBAC Permission Enforcement (Union Strategy)

*For any* user with a set of assigned roles, and any action-resource combination, the permission check SHALL grant access if and only if at least one of the user's roles includes permission for that action on that resource's Origin_Code.

**Validates: Requirements 5.1, 5.2, 5.3**

### Property 10: Origin_Code Document Visibility Scoping

*For any* document listing or search query executed by a user, all returned documents SHALL have an Origin_Code that is within the set of Origin_Codes permitted by the user's roles.

**Validates: Requirements 5.5**

### Property 11: Search Filter AND Logic

*For any* combination of active search filters (Discipline_Code, Document_Type_Code, Origin_Code, date range, status, uploader), all documents in the result set SHALL satisfy every active filter criterion simultaneously.

**Validates: Requirements 6.1, 6.5**

### Property 12: Date Range Validation

*For any* pair of dates submitted as a date range filter, the system SHALL accept the range if and only if the start date is less than or equal to the end date.

**Validates: Requirements 6.8**

### Property 13: Pagination Metadata Correctness

*For any* total result count and page size, the pagination metadata SHALL report total_pages equal to ceil(total_count / page_size), and for any requested page number, the returned items SHALL be the correct subset of size at most page_size.

**Validates: Requirements 6.3, 7.1, 7.5**

### Property 14: AI Response Code Validation

*For any* AI classification response containing suggested Discipline_Code and Document_Type_Code, the system SHALL accept the suggestion if and only if both codes belong to their respective defined valid sets; otherwise the suggestion SHALL be discarded.

**Validates: Requirements 8.6**

### Property 15: Login Throttle Enforcement

*For any* sequence of login attempts by the same user, if more than 5 attempts fail within a 1-minute window, subsequent attempts SHALL be rejected for 60 seconds regardless of credential correctness.

**Validates: Requirements 9.10**

### Property 16: Deactivated Subsidiary Upload Prevention

*For any* document upload targeting a deactivated subsidiary's Origin_Code, the system SHALL reject the upload.

**Validates: Requirements 12.3**

### Property 17: Document-Subsidiary Association

*For any* document uploaded by a user, the document's Origin_Code SHALL match the Origin_Code of the subsidiary to which the uploading user is assigned.

**Validates: Requirements 12.4**

### Property 18: Cross-Subsidiary Search Scoping

*For any* user without cross-subsidiary view permission, search results SHALL contain only documents whose Origin_Code matches the user's assigned subsidiary. For any user with cross-subsidiary view permission, search results MAY contain documents from any active subsidiary.

**Validates: Requirements 12.5**

### Property 19: Document Number Parsing Round Trip

*For any* valid document number string (4-segment general or 6-segment technical), parsing the string into its constituent segments and then formatting those segments back into a string SHALL produce output identical to the original input.

**Validates: Requirements 13.1, 13.2, 13.3, 13.4**

### Property 20: Parsing Error for Invalid Segment Count

*For any* hyphen-delimited string that does not contain exactly 4 or 6 segments, the parser SHALL return an error indicating the expected segment count.

**Validates: Requirements 13.5**

### Property 21: Parsing Error Identifies Invalid Segment

*For any* document number string with correct segment count but containing one or more segments that do not match their expected code set, the parser SHALL return an error identifying at least one invalid segment by position and name.

**Validates: Requirements 13.6**

## Error Handling

### Error Categories

| Category | Handling Strategy | User Notification |
|---|---|---|
| **Validation Errors** | Laravel Form Request rejects before processing. Return 422 with field-specific errors. | SweetAlert2 toast listing invalid fields |
| **File Storage Failure** | MinIO upload fails → no metadata saved → error returned | SweetAlert2 error toast: "File upload failed" |
| **Metadata Save Failure** | DB insert fails after MinIO success → delete MinIO file (rollback) → error returned | SweetAlert2 error toast: "Document save failed" |
| **AI Service Timeout** | GuzzleHttp timeout (30s) → fall back to manual classification | Info toast: "AI suggestions unavailable" |
| **Permission Denied** | RBAC check fails → 403 response | SweetAlert2 error toast: "Insufficient permissions" |
| **Sequence Exhausted** | Counter at 999 → reject upload with clear error | SweetAlert2 error toast: "Number capacity exhausted for this discipline" |
| **Concurrency Conflict** | DB lock timeout → retry once, then fail | SweetAlert2 error toast: "Please try again" |
| **Network/Server Error** | AJAX request fails → retain current UI state | SweetAlert2 error toast with error category |
| **Authentication Required** | Auth middleware intercepts → redirect to login | Redirect (no toast) |
| **Rate Limit Exceeded** | Throttle middleware → 429 response | SweetAlert2 error toast: "Too many attempts, try again in 60 seconds" |

### Transaction Handling

```php
// Upload workflow with rollback
DB::beginTransaction();
try {
    $path = Storage::disk('minio')->put($key, $file);
    $document = $this->documentRepository->create($metadata);
    DB::commit();
} catch (\Exception $e) {
    DB::rollBack();
    if (isset($path)) {
        Storage::disk('minio')->delete($path);
    }
    throw $e;
}
```

### Number Generation Concurrency

```php
// Pessimistic locking to prevent duplicate numbers
DB::transaction(function () use ($scopeKey, $discipline, $originCode) {
    $sequence = NumberSequence::where('scope_key', $scopeKey)
        ->where('discipline_code', $discipline)
        ->where('origin_code', $originCode)
        ->lockForUpdate()
        ->first();

    if ($sequence && $sequence->current_number >= 999) {
        throw new SequenceExhaustedException($scopeKey, $discipline);
    }

    $nextNumber = $sequence ? $sequence->current_number + 1 : 1;
    // upsert sequence record...
    return str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
});
```

## Testing Strategy

### Dual Testing Approach

The DMS uses both unit tests and property-based tests for comprehensive coverage:

- **Unit tests (Pest/PHPUnit)**: Specific examples, edge cases, integration points, error conditions
- **Property-based tests (PhpQuickCheck or custom property runner)**: Universal properties across randomized inputs

### Property-Based Testing Configuration

- **Library**: [phpquickcheck/phpquickcheck](https://github.com/steos/php-quickcheck) or a custom property test runner using Faker for generation
- **Minimum iterations**: 100 per property test
- **Tag format**: `Feature: document-management-system, Property {N}: {property_text}`

Since PHP has limited PBT library support compared to Haskell/JS, the implementation will use Pest with a custom `property()` helper that runs assertions across 100+ generated inputs using `fakerphp/faker` for data generation.

### Test Categories

| Category | Scope | Examples |
|---|---|---|
| **Property Tests** | NumberGeneratorService, parser, validators, RBAC resolution, pagination math | Properties 1–21 above |
| **Unit Tests** | Service methods with mocked repos, form request validation, individual components | Approval state transitions, error responses |
| **Integration Tests** | Full request lifecycle with DB | Upload flow, approval flow, search with filters |
| **Smoke Tests** | Architecture compliance, security config | CSRF active, auth middleware, directory structure |

### Key Test Files

```
tests/
├── Unit/
│   ├── Services/
│   │   ├── NumberGeneratorServiceTest.php    (Properties 1-5, 19-21)
│   │   ├── RBACServiceTest.php              (Properties 9, 10, 18)
│   │   ├── SearchServiceTest.php            (Properties 11, 12, 13)
│   │   ├── DocumentServiceTest.php          (Properties 6, 16, 17)
│   │   ├── ApprovalServiceTest.php          (Properties 7, 8)
│   │   └── AIClassificationServiceTest.php  (Property 14)
│   ├── Properties/
│   │   └── DocumentNumberPropertiesTest.php (Round-trip, format, validation)
│   └── Validators/
│       └── CodeValidationTest.php           (Property 4)
├── Feature/
│   ├── DocumentUploadTest.php
│   ├── ApprovalWorkflowTest.php
│   ├── SearchTest.php
│   ├── RBACTest.php
│   ├── AuthThrottleTest.php                 (Property 15)
│   └── CompanyManagementTest.php
└── Smoke/
    ├── ArchitectureComplianceTest.php
    └── SecurityConfigTest.php
```

### Property Test Implementation Pattern

```php
// Example: Property 19 - Document Number Parsing Round Trip
it('round-trips any valid general document number', function () {
    $service = app(NumberGeneratorService::class);
    $disciplines = ['AP','AU','CD','CS','EL','EN','GE','GM','HS','IC','ME','NC','PE','PL','PM','QA','TD','VD'];
    $types = ['BR','CA','CC','CE','CH','CL','CM','CT','DE','DG','DR','DS','EV','FO','IN','LP','LS','MA','MM','OS','PC','PL','PR','PT','RE','RP','RQ','SL','SP','ST','TS'];

    for ($i = 0; $i < 100; $i++) {
        $discipline = fake()->randomElement($disciplines);
        $type = fake()->randomElement($types);
        $origin = fake()->randomElement(['YTKC','NSTT','PRSS','TMRI','MBID']);
        $number = str_pad(fake()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT);
        $input = "{$discipline}-{$type}-{$origin}-{$number}";

        $parsed = $service->parseDocumentNumber($input);
        $formatted = $service->formatDocumentNumber($parsed);

        expect($formatted)->toBe($input);
    }
})->tag('Feature: document-management-system, Property 19: Document number parsing round trip');
```
