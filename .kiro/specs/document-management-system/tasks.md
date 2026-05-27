# Implementation Plan: Document Management System

## Overview

This plan implements a complete Document Management System (DMS) for Yatika Corp using Laravel with the Repository Service Pattern. The system provides automatic document numbering (general 4-segment and technical 6-segment), MinIO file storage, approval workflows, RBAC scoped by Origin_Code, AI-assisted classification, and an AJAX-driven UI. Implementation proceeds from foundational data models and core services outward to controllers, UI, and integration.

## Tasks

- [x] 1. Set up project structure, interfaces, and database schema
  - [x] 1.1 Create directory structure and base interfaces
    - Create directories: `app/Repositories`, `app/Services`, `app/Repositories/Interfaces`
    - Define repository interfaces: `DocumentRepositoryInterface`, `NumberSequenceRepositoryInterface`, `ApprovalRepositoryInterface`, `RoleRepositoryInterface`, `CompanyRepositoryInterface`, `UserRepositoryInterface`
    - Define service interfaces where needed for DI
    - Register interface bindings in a `RepositoryServiceProvider`
    - _Requirements: 11.1, 11.5, 11.6_

  - [x] 1.2 Create database migrations
    - Create migration for `companies` table (id, origin_code unique, legal_name, status enum, timestamps)
    - Create migration for `projects` table (id, code unique, name, company_id FK, timestamps)
    - Create migration for `roles` table (id, name, is_system boolean, permissions JSON, timestamps)
    - Create migration for `role_user` pivot table (user_id, role_id, company_id)
    - Create migration for `documents` table with all fields per data model
    - Create migration for `approvals` table (id, document_id FK, approver_id FK, action enum, rejection_reason nullable, actioned_at)
    - Create migration for `number_sequences` table (id, scope_key unique, discipline_code, origin_code, current_number, updated_at)
    - Create migration for `ai_classifications` table (id, document_id FK, suggested_discipline, suggested_type, extracted_metadata JSON, user_action enum, timestamps)
    - Each migration must have up() and down() methods
    - _Requirements: 11.2_

  - [x] 1.3 Create Eloquent models with relationships
    - Create `Company` model with relationships (hasMany documents, hasMany projects, belongsToMany users via role_user)
    - Create `Project` model with belongsTo Company
    - Create `Role` model with belongsToMany User, is_system attribute
    - Create `Document` model with all relationships (belongsTo User, belongsTo Company, hasMany Approval, hasOne AIClassification)
    - Create `Approval` model with belongsTo Document, belongsTo User
    - Create `NumberSequence` model
    - Create `AIClassification` model with belongsTo Document
    - _Requirements: 11.3_

- [x] 2. Implement document numbering services
  - [x] 2.1 Implement NumberGeneratorService for general documents
    - Implement `generateGeneralNumber(discipline, type, origin): string` producing format `XX-XX-XXXX-NNN`
    - Use pessimistic locking (`lockForUpdate()`) on number_sequences table
    - Validate Discipline_Code against 18 defined codes
    - Validate Document_Type_Code against 32 defined codes
    - Validate Origin_Code against registered active companies
    - Assign zero-padded 3-digit sequential number (001-999)
    - Throw `SequenceExhaustedException` when counter reaches 999
    - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 1.6, 1.7, 1.8_

  - [ ]* 2.2 Write property test for general document number format
    - **Property 1: General Document Number Format Correctness**
    - Generate random valid Discipline_Code, Document_Type_Code, Origin_Code combinations
    - Assert output matches pattern `[A-Z]{2}-[A-Z]{2}-[A-Z]{2,4}-\d{3}`
    - **Validates: Requirements 1.1**

  - [x] 2.3 Implement NumberGeneratorService for technical documents
    - Implement `generateTechnicalNumber(project, discipline, type, area, origin): string` producing 6-segment format
    - Validate Project code against registered projects
    - Validate System_Area_Code against defined area codes (1000-9600 series and 0000)
    - Sequence numbers scoped per project + discipline combination
    - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5, 2.6_

  - [ ]* 2.4 Write property test for technical document number format
    - **Property 2: Technical Document Number Format Correctness**
    - Generate random valid 6-segment combinations
    - Assert output matches 6-segment hyphenated pattern
    - **Validates: Requirements 2.1**

  - [ ]* 2.5 Write property test for sequential number uniqueness
    - **Property 3: Sequential Number Uniqueness Per Scope**
    - Generate N numbers within same scope and assert strictly incrementing with no duplicates or gaps
    - **Validates: Requirements 1.2, 2.2, 12.6**

  - [ ]* 2.6 Write property test for segment code validation
    - **Property 4: Segment Code Validation**
    - For random strings, assert validation accepts iff string is in defined code set
    - **Validates: Requirements 1.3, 1.4, 1.5, 2.3, 2.4**

  - [ ]* 2.7 Write property test for validation error segment identification
    - **Property 5: Validation Error Segment Identification**
    - For submissions with exactly one invalid segment, assert error identifies the invalid segment by position and name
    - **Validates: Requirements 1.7, 2.5**

- [x] 3. Implement document number parsing service
  - [x] 3.1 Implement parseDocumentNumber and formatDocumentNumber
    - Implement `parseDocumentNumber(string): DocumentNumber` that splits by hyphen and validates segment count (4 or 6)
    - Validate each segment against its code set
    - Return structured DocumentNumber value object
    - Implement `formatDocumentNumber(DocumentNumber): string` that joins segments with hyphens
    - Return parsing errors with segment position and name for invalid segments
    - Return error for strings without exactly 4 or 6 segments
    - _Requirements: 13.1, 13.2, 13.3, 13.4, 13.5, 13.6_

  - [ ]* 3.2 Write property test for document number parsing round trip
    - **Property 19: Document Number Parsing Round Trip**
    - For any valid document number string, parse then format must produce identical output
    - **Validates: Requirements 13.1, 13.2, 13.3, 13.4**

  - [ ]* 3.3 Write property test for parsing error on invalid segment count
    - **Property 20: Parsing Error for Invalid Segment Count**
    - For strings not containing exactly 4 or 6 segments, assert parser returns error indicating expected count
    - **Validates: Requirements 13.5**

  - [ ]* 3.4 Write property test for parsing error identifying invalid segment
    - **Property 21: Parsing Error Identifies Invalid Segment**
    - For strings with correct segment count but invalid segment values, assert parser identifies invalid segment
    - **Validates: Requirements 13.6**

- [x] 4. Checkpoint - Core numbering services
  - Ensure all tests pass, ask the user if questions arise.

- [x] 5. Implement RBAC service and middleware
  - [x] 5.1 Implement RBACService
    - Implement `checkPermission(user, action, resource): bool` using union strategy across all user roles
    - Implement `getUserPermissions(user): PermissionSet` resolving all permissions from all roles
    - Implement `getVisibleOriginCodes(user): array` returning Origin_Codes from user's roles
    - Enforce max 10 roles per user
    - Support system-defined admin role that cannot be deleted or reduced
    - _Requirements: 5.1, 5.2, 5.3, 5.5, 5.7, 5.8_

  - [x] 5.2 Implement RBAC middleware
    - Create middleware that checks permissions on each request using RBACService
    - Return 403 with appropriate error message on denial
    - Hide restricted UI elements from users lacking permission
    - _Requirements: 5.1, 5.3_

  - [ ]* 5.3 Write property test for RBAC permission enforcement
    - **Property 9: RBAC Permission Enforcement (Union Strategy)**
    - For any user with N roles, assert access granted iff at least one role permits the action on the resource's Origin_Code
    - **Validates: Requirements 5.1, 5.2, 5.3**

  - [ ]* 5.4 Write property test for Origin_Code document visibility scoping
    - **Property 10: Origin_Code Document Visibility Scoping**
    - For any document listing query, assert all returned documents have Origin_Code within user's permitted set
    - **Validates: Requirements 5.5**

  - [ ]* 5.5 Write property test for cross-subsidiary search scoping
    - **Property 18: Cross-Subsidiary Search Scoping**
    - Assert users without cross-subsidiary permission only see own subsidiary's documents
    - **Validates: Requirements 12.5**

- [x] 6. Implement CompanyService and RoleService
  - [x] 6.1 Implement CompanyService
    - Implement `register(originCode, name): Company` with validation (2-4 uppercase letters, unique)
    - Implement `deactivate(companyId): void` setting status to inactive
    - Implement `isActive(originCode): bool`
    - Support max 50 registered subsidiaries
    - _Requirements: 12.1, 12.2, 12.3_

  - [x] 6.2 Implement role management in RBACService
    - Implement create, modify, delete custom roles with per-action per-Origin_Code permissions
    - Prevent deletion of roles assigned to users
    - Prevent deletion or reduction of system admin role
    - Apply permission changes within 5 seconds
    - _Requirements: 5.4, 5.6, 5.7, 5.8_

  - [ ]* 6.3 Write property test for deactivated subsidiary upload prevention
    - **Property 16: Deactivated Subsidiary Upload Prevention**
    - For any upload targeting a deactivated subsidiary's Origin_Code, assert rejection
    - **Validates: Requirements 12.3**

- [x] 7. Implement DocumentService and file upload workflow
  - [x] 7.1 Implement DocumentService upload with MinIO
    - Implement `upload(file, metadata): Document` using `Storage::disk('minio')`
    - Wrap in DB transaction with MinIO rollback on failure
    - Validate file MIME type against allowlist (PDF, DOC, DOCX, JPG, PNG)
    - Validate file size (max 50 MB)
    - Set initial status to Pending
    - Associate document with user's subsidiary Origin_Code
    - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5, 3.6, 3.7, 3.8, 12.4_

  - [x] 7.2 Implement DocumentService delete and retrieve
    - Implement `delete(documentId): void` removing file from MinIO and metadata from DB
    - Implement `getById(documentId): Document`
    - Implement `listForUser(user, filters, pagination): PaginatedResult` with RBAC scoping
    - _Requirements: 5.5, 7.1_

  - [ ]* 7.3 Write property test for file upload validation
    - **Property 6: File Upload Validation**
    - For random MIME types and sizes, assert acceptance iff MIME is in allowlist AND size <= 50 MB
    - **Validates: Requirements 3.4, 3.8**

  - [ ]* 7.4 Write property test for document-subsidiary association
    - **Property 17: Document-Subsidiary Association**
    - For any uploaded document, assert Origin_Code matches uploading user's assigned subsidiary
    - **Validates: Requirements 12.4**

- [x] 8. Implement ApprovalService
  - [x] 8.1 Implement ApprovalService
    - Implement `approve(documentId, approverId): void` changing status to Approved, recording approver and timestamp
    - Implement `reject(documentId, approverId, reason): void` keeping status Pending, recording rejection details
    - Validate rejection reason length (10-500 characters)
    - Implement `getPendingQueue(approverId): Collection` ordered by upload date ascending
    - Check approver permission before allowing action
    - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.7_

  - [ ]* 8.2 Write property test for approval queue ordering
    - **Property 7: Approval Queue Ordering**
    - For any set of pending documents, assert queue ordered by upload date ascending
    - **Validates: Requirements 4.1**

  - [ ]* 8.3 Write property test for rejection reason validation
    - **Property 8: Rejection Reason Validation**
    - For random strings, assert acceptance iff length is between 10 and 500 characters
    - **Validates: Requirements 4.7**

- [x] 9. Implement SearchService
  - [x] 9.1 Implement SearchService with filters and pagination
    - Implement `search(filters: SearchFilters, pagination: PaginationParams): PaginatedResult`
    - Support filtering by Discipline_Code, Document_Type_Code, Origin_Code, date range, status, uploader
    - Apply all filters with AND logic
    - Validate date range (start <= end)
    - Apply RBAC scoping to limit results by user's permitted Origin_Codes
    - Return paginated results with metadata (total_pages, current_page, total_count)
    - _Requirements: 6.1, 6.2, 6.3, 6.5, 6.8_

  - [ ]* 9.2 Write property test for search filter AND logic
    - **Property 11: Search Filter AND Logic**
    - For any combination of active filters, assert all results satisfy every filter simultaneously
    - **Validates: Requirements 6.1, 6.5**

  - [ ]* 9.3 Write property test for date range validation
    - **Property 12: Date Range Validation**
    - For random date pairs, assert acceptance iff start <= end
    - **Validates: Requirements 6.8**

  - [ ]* 9.4 Write property test for pagination metadata correctness
    - **Property 13: Pagination Metadata Correctness**
    - For any total count and page size, assert total_pages = ceil(total/size) and correct subset returned
    - **Validates: Requirements 6.3, 7.1, 7.5**

- [x] 10. Checkpoint - Core services complete
  - Ensure all tests pass, ask the user if questions arise.

- [x] 11. Implement AIClassificationService
  - [x] 11.1 Implement AIClassificationService
    - Implement `classify(fileContent): ClassificationSuggestion` calling ai.sumopod.com via GuzzleHttp
    - Set 30-second timeout
    - Validate returned codes against defined valid sets; discard invalid suggestions
    - Implement `extractMetadata(fileContent): MetadataExtraction` for title, author, date
    - Gracefully handle timeouts and failures (fall back to manual classification)
    - _Requirements: 8.1, 8.2, 8.3, 8.4, 8.5, 8.6_

  - [ ]* 11.2 Write property test for AI response code validation
    - **Property 14: AI Response Code Validation**
    - For random AI responses with suggested codes, assert acceptance iff both codes are in valid sets
    - **Validates: Requirements 8.6**

- [x] 12. Implement Form Requests and validation
  - [x] 12.1 Create Form Request classes
    - Create `StoreDocumentRequest` validating file MIME, size, required metadata
    - Create `ApproveDocumentRequest` validating document exists and user is approver
    - Create `RejectDocumentRequest` validating reason length 10-500 chars
    - Create `StoreRoleRequest` validating role name, permissions array, Origin_Code scope
    - Create `SearchRequest` validating date range, filter codes
    - Create `StoreCompanyRequest` validating Origin_Code format (2-4 uppercase), uniqueness, name required
    - Each with `rules()` and `authorize()` methods
    - _Requirements: 9.1, 9.8, 11.4_

- [x] 13. Implement Controllers
  - [x] 13.1 Implement DocumentController
    - CRUD endpoints delegating to DocumentService
    - Upload endpoint triggering NumberGeneratorService and AI classification
    - Download endpoint serving file from MinIO
    - Use StoreDocumentRequest for validation
    - Return JSON responses for AJAX consumption
    - _Requirements: 3.1, 3.2, 3.3, 10.1_

  - [x] 13.2 Implement ApprovalController
    - Approve/reject endpoints delegating to ApprovalService
    - Pending queue endpoint for approver dashboard
    - Use ApproveDocumentRequest and RejectDocumentRequest
    - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5, 4.6, 4.7_

  - [x] 13.3 Implement SearchController
    - Search endpoint delegating to SearchService
    - Use SearchRequest for validation
    - Return paginated JSON results
    - _Requirements: 6.1, 6.3, 6.4, 6.5, 6.6_

  - [x] 13.4 Implement RoleController and CompanyController
    - RoleController: CRUD for roles delegating to RBACService
    - CompanyController: Register, modify, deactivate subsidiaries delegating to CompanyService
    - Use StoreRoleRequest and StoreCompanyRequest
    - _Requirements: 5.4, 5.6, 12.1, 12.2_

  - [x] 13.5 Implement AuthController with throttling
    - Login/logout endpoints
    - Enforce max 5 failed attempts per minute, lock for 60 seconds
    - Use Laravel's built-in RateLimiter
    - _Requirements: 9.5, 9.6, 9.10_

  - [ ]* 13.6 Write property test for login throttle enforcement
    - **Property 15: Login Throttle Enforcement**
    - For sequences of >5 failed attempts within 1 minute, assert subsequent attempts rejected for 60 seconds
    - **Validates: Requirements 9.10**

- [x] 14. Implement routes and middleware stack
  - [x] 14.1 Define routes and apply middleware
    - Define API/web routes for all controllers
    - Apply auth middleware to all protected routes
    - Apply CSRF middleware to state-changing requests
    - Apply RBAC middleware per-route (permission middleware)
    - Apply throttle middleware to auth routes
    - _Requirements: 9.4, 9.5, 9.9_

- [x] 15. Checkpoint - Backend complete
  - Ensure all tests pass, ask the user if questions arise.

- [x] 16. Implement Blade views and AJAX UI
  - [x] 16.0 Set up DaisyUI 5 and Tailwind CSS 4
    - Install DaisyUI 5: `npm i -D daisyui@latest`
    - Update the project CSS file (e.g. `resources/css/app.css`) to include:
      ```css
      @import "tailwindcss";
      @plugin "daisyui" {
        themes: corporate --default;
      }
      ```
    - Do NOT use `tailwind.config.js` — Tailwind CSS v4 only needs the CSS file configuration
    - Verify the build compiles successfully: `npm run build`
    - Confirm DaisyUI component classes (e.g. `btn`, `card`) are available in compiled output
    - _Requirements: 9.3, 10.7_

  - [x] 16.1 Create Blade layout and document views
    - Create main layout with responsive design (768px-1920px) using DaisyUI `drawer` component:
      - Wrap entire page in `<div class="drawer lg:drawer-open">` for sidebar + content layout
      - Sidebar: `<div class="drawer-side">` containing a `<ul class="menu bg-base-200 min-h-full w-64 p-4">` with navigation items
      - Top bar: `<div class="navbar bg-base-100 shadow-sm">` inside `drawer-content`, including `avatar` for user profile display and `breadcrumbs` for navigation context
      - Main content area inside `<div class="drawer-content">`
    - Create document list view:
      - Use `<table class="table table-zebra w-full">` for the document list
      - Status column: use `<span class="badge badge-success">Approved</span>`, `<span class="badge badge-warning">Pending</span>`, `<span class="badge badge-error">Rejected</span>`
      - Action buttons per row: `<button class="btn btn-ghost btn-sm">` with `tooltip` for icon hints
      - Filter bar: use `<select class="select select-bordered">` and `<input class="input input-bordered">` for filter fields; wrap filter dropdowns in `dropdown` component
      - Category tabs: use `<div class="tabs tabs-bordered">` with `<button class="tab tab-active">` to switch between General and Technical document views
      - Pagination: use `<div class="join">` with `<button class="join-item btn">` for pagination controls
    - Create document upload form:
      - Wrap form in `<div class="card bg-base-100 shadow-md"><div class="card-body">`
      - File input: `<input type="file" class="file-input file-input-bordered w-full">`
      - Text fields: `<input class="input input-bordered w-full">` for title, description, etc.
      - Select fields: `<select class="select select-bordered w-full">` for Discipline_Code, Document_Type_Code, Origin_Code
      - Textarea: `<textarea class="textarea textarea-bordered w-full">` for notes/description
      - AI suggestion display: render inside a `<div class="alert alert-info">` with accept/reject `btn btn-sm` buttons
      - Submit button: `<button class="btn btn-primary w-full">`
    - Create document detail/approval view:
      - Wrap document metadata in `<div class="card bg-base-100 shadow-md"><div class="card-body">`
      - Document status: `<span class="badge badge-lg badge-success/warning/error">`
      - Approval actions: `<button class="btn btn-success">Approve</button>` and `<button class="btn btn-error">Reject</button>` inside `<div class="card-actions">`
      - Rejection reason field: `<textarea class="textarea textarea-bordered w-full">`
    - Dashboard statistics: use `<div class="stat">` with `<div class="stat-title">` and `<div class="stat-value">` for document counts by status
    - Use `{{ }}` syntax for XSS protection on all dynamic values
    - _Requirements: 9.3, 10.7_

  - [x] 16.2 Implement jQuery AJAX interactions
    - Implement AJAX for all CRUD operations (no page reloads)
    - Implement 1-second debounce on search input
    - Implement pagination navigation via AJAX
    - Loading states: add `<span class="loading loading-spinner loading-sm"></span>` inside buttons during requests; also add `btn-disabled` class to the triggering button while the request is in flight; remove both within 500ms after completion
    - Show loading indicators within 200ms of request start
    - Implement SweetAlert2 confirmation dialogs for destructive actions (delete, reject)
    - _Requirements: 6.2, 7.2, 7.4, 10.1, 10.4, 10.5, 10.6_

  - [x] 16.3 Implement notifications
    - Use DaisyUI `alert` components for inline page notifications:
      - `<div role="alert" class="alert alert-success">` for success messages
      - `<div role="alert" class="alert alert-error">` for error messages
      - `<div role="alert" class="alert alert-warning">` for warnings
      - `<div role="alert" class="alert alert-info">` for informational messages
    - Use SweetAlert2 toasts for transient pop-up notifications (auto-dismiss):
      - Success toasts auto-dismiss after 3 seconds
      - Error toasts auto-dismiss after 5 seconds
      - Style SweetAlert2 toasts using daisyUI semantic color variables (e.g. `var(--color-success)`) for consistency with the active theme
    - Error categorization (server error, network timeout, validation failure)
    - Approval/rejection notifications to document uploader
    - _Requirements: 4.5, 4.6, 10.2, 10.3, 10.8_

- [x] 17. Implement admin views
  - [x] 17.1 Create role management and company management views
    - Create role CRUD interface with permission matrix:
      - Render the permission matrix as a `<table class="table table-zebra">` with roles as columns and permissions as rows
      - Use `<input type="checkbox" class="checkbox checkbox-primary">` for each permission cell
      - Role action buttons: `<button class="btn btn-primary btn-sm">Add Role</button>`, `<button class="btn btn-error btn-sm">Delete</button>`
      - Wrap create/edit role form in a DaisyUI `modal` (`<dialog class="modal">` with `<div class="modal-box">` and `<div class="modal-action">`) triggered via AJAX
      - Use `<input class="input input-bordered w-full">` for role name field
    - Create company registry interface:
      - List companies in a `<table class="table table-zebra">` with status shown as `<span class="badge badge-success">Active</span>` or `<span class="badge badge-error">Inactive</span>`
      - Add/edit company form in a DaisyUI `modal` with `<input class="input input-bordered">` for Origin_Code and name fields
      - Deactivate action: `<button class="btn btn-warning btn-sm">Deactivate</button>` with SweetAlert2 confirmation dialog
    - Use AJAX for all operations; show `loading loading-spinner` inside buttons during requests
    - Hide UI elements based on user permissions (controlled server-side via Blade `@can` / `@cannot`)
    - _Requirements: 5.1, 5.4, 12.1, 12.2_

- [x] 18. Configure MinIO and filesystems
  - [x] 18.1 Configure Laravel filesystem for MinIO
    - Add MinIO disk configuration in `config/filesystems.php`
    - Set up environment variables for MinIO connection
    - Ensure `Storage::disk('minio')` works for put/get/delete operations
    - _Requirements: 3.1_

- [x] 19. Final checkpoint - Full system integration
  - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Each task references specific requirements for traceability
- Checkpoints ensure incremental validation
- Property tests validate universal correctness properties from the design document
- Unit tests validate specific examples and edge cases
- The Repository Service Pattern is enforced throughout: Controllers → Services → Repositories
- All file operations use `Storage::disk('minio')` abstraction
- Pessimistic locking is required for number sequence generation to prevent duplicates

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1.1", "1.2"] },
    { "id": 1, "tasks": ["1.3", "18.1"] },
    { "id": 2, "tasks": ["2.1", "3.1", "5.1", "6.1"] },
    { "id": 3, "tasks": ["2.2", "2.3", "3.2", "3.3", "3.4", "5.2", "5.3", "5.4", "5.5", "6.2", "6.3"] },
    { "id": 4, "tasks": ["2.4", "2.5", "2.6", "2.7", "7.1"] },
    { "id": 5, "tasks": ["7.2", "7.3", "7.4", "8.1", "9.1", "11.1"] },
    { "id": 6, "tasks": ["8.2", "8.3", "9.2", "9.3", "9.4", "11.2", "12.1"] },
    { "id": 7, "tasks": ["13.1", "13.2", "13.3", "13.4", "13.5"] },
    { "id": 8, "tasks": ["13.6", "14.1"] },
    { "id": 9, "tasks": ["16.0"] },
    { "id": 10, "tasks": ["16.1", "17.1"] },
    { "id": 11, "tasks": ["16.2", "16.3"] }
  ]
}
```
