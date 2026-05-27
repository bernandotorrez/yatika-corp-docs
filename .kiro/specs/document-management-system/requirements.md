# Requirements Document

## Introduction

This document defines the requirements for the Document Management System (DMS) for PT Yatika Corporindo Tama (Yatika Corp) and all its subsidiaries. The system enables centralized document processing, uploading, tracking, retrieval, and approval workflows across the corporate group. It features automatic document numbering, MinIO-based file storage, role-based access control, AI-assisted classification, and a seamless AJAX-driven user interface built on Laravel with the Repository Service Pattern.

## Glossary

- **DMS**: The Document Management System application for Yatika Corp group
- **Document_Number_Generator**: The subsystem responsible for generating unique document numbers per discipline
- **File_Storage_Service**: The MinIO/S3-compatible object storage service for physical document files
- **Metadata_Store**: The relational database storing document metadata (number, origin, date, uploader, status)
- **RBAC_Module**: The Role-Based Access Control module managing user permissions and roles
- **AI_Service**: The external AI endpoint (ai.sumopod.com, model: gemini/gemini-2.5-flash-lite) accessed via GuzzleHttp
- **Search_Engine**: The server-side search subsystem with debounce capability
- **Notification_Service**: The SweetAlert2-based toast notification subsystem
- **General_Document**: A document following the 4-segment format: Discipline-Type-Origin-Number (e.g., GE-DE-YTKC-005)
- **Technical_Document**: A project document following the 6-segment format: Project-Discipline-Type-System/Area-Origin-Number (e.g., RKEF-PE-DR-NSTT-4400-345)
- **Discipline_Code**: One of 18 classification codes (AP, AU, CD, CS, EL, EN, GE, GM, HS, IC, ME, NC, PE, PL, PM, QA, TD, VD)
- **Document_Type_Code**: One of 32 document type codes (BR, CA, CC, CE, CH, CL, CM, CT, DE, DG, DR, DS, EV, FO, IN, LP, LS, MA, MM, OS, PC, PL, PR, PT, RE, RP, RQ, SL, SP, ST, TS)
- **Origin_Code**: A code representing a company within the Yatika Corp group (YTKC, NSTT, PRSS, TMRI, MBID, etc.)
- **System_Area_Code**: A numeric code (1000-9600 series) identifying a system or area in a technical project
- **User**: An authenticated person interacting with the DMS
- **Approver**: A user with permission to approve or reject documents
- **Upload_Handler**: The subsystem managing the document upload workflow

## Requirements

### Requirement 1: Automatic Document Numbering for General Documents

**User Story:** As a user, I want general documents to receive an automatically generated unique number, so that I do not have to manually assign numbers and duplicates are prevented.

#### Acceptance Criteria

1. WHEN a user submits a General_Document upload with a selected Discipline_Code, Document_Type_Code, and Origin_Code, THE Document_Number_Generator SHALL produce a number in the format Discipline-Type-Origin-Number (e.g., GE-DE-YTKC-005) and return it to the user within 3 seconds
2. THE Document_Number_Generator SHALL assign a zero-padded sequential 3-digit number (001–999) unique within the selected Discipline_Code, starting from the next available number after the highest existing number for that Discipline_Code
3. THE Document_Number_Generator SHALL validate that the Discipline_Code is one of the 18 defined codes (AP, AU, CD, CS, EL, EN, GE, GM, HS, IC, ME, NC, PE, PL, PM, QA, TD, VD)
4. THE Document_Number_Generator SHALL validate that the Document_Type_Code is one of the 32 defined codes (BR, CA, CC, CE, CH, CL, CM, CT, DE, DG, DR, DS, EV, FO, IN, LP, LS, MA, MM, OS, PC, PL, PR, PT, RE, RP, RQ, SL, SP, ST, TS)
5. THE Document_Number_Generator SHALL validate that the Origin_Code corresponds to a registered company in the Yatika Corp group
6. IF two users submit documents simultaneously for the same Discipline_Code, THEN THE Document_Number_Generator SHALL assign distinct sequential numbers without duplication or gaps
7. IF any of the submitted Discipline_Code, Document_Type_Code, or Origin_Code fails validation, THEN THE Document_Number_Generator SHALL reject the submission and display an error message indicating which code is invalid
8. IF the sequential number for a Discipline_Code has reached 999, THEN THE Document_Number_Generator SHALL reject the submission and display an error message indicating the number capacity for that discipline has been exhausted

### Requirement 2: Automatic Document Numbering for Technical Documents

**User Story:** As a user, I want technical/project documents to receive an automatically generated unique number with project context, so that project documents are properly classified and traceable.

#### Acceptance Criteria

1. WHEN a user submits a Technical_Document upload, THE Document_Number_Generator SHALL produce a number in the format Project-Discipline-Type-System/Area-Origin-Number (e.g., RKEF-PE-DR-NSTT-4400-345)
2. THE Document_Number_Generator SHALL assign a zero-padded sequential 3-digit number (001–999) unique within the selected Discipline_Code for that project
3. THE Document_Number_Generator SHALL validate that the System_Area_Code is a valid numeric code from the defined area codes (1000-9600 series and 0000)
4. THE Document_Number_Generator SHALL require a valid project code as the first segment, validated against the registered projects in the system
5. IF an invalid combination of segments is provided, THEN THE Document_Number_Generator SHALL reject the submission and return a descriptive validation error indicating which segment is invalid
6. IF the sequential number for a project and Discipline_Code combination has reached 999, THEN THE Document_Number_Generator SHALL reject the submission and display an error message indicating the number capacity has been exhausted

### Requirement 3: Document Upload and Storage

**User Story:** As a user, I want to upload document files and have them stored securely, so that documents are preserved and accessible for future retrieval.

#### Acceptance Criteria

1. WHEN a user submits a document file, THE Upload_Handler SHALL store the physical file in the File_Storage_Service (MinIO)
2. WHEN a file is stored successfully, THE Upload_Handler SHALL save document metadata (document number, origin, date, uploader, status) to the Metadata_Store
3. WHEN both file storage and metadata save complete, THE DMS SHALL make the document appear in search results and document listings without requiring manual re-indexing or delay
4. THE Upload_Handler SHALL accept files in PDF, Word (DOC/DOCX), and image formats (JPG, PNG) with a maximum file size of 50 MB per file
5. IF the file upload to MinIO fails, THEN THE Upload_Handler SHALL not save metadata to the database and SHALL display an error notification to the user via the Notification_Service
6. THE Upload_Handler SHALL set the initial document status to Pending upon successful upload
7. IF the metadata save to the Metadata_Store fails after the file has been stored in MinIO, THEN THE Upload_Handler SHALL delete the stored file from MinIO and SHALL display an error notification to the user via the Notification_Service
8. IF the submitted file exceeds 50 MB or has a MIME type not matching the accepted formats (PDF, DOC, DOCX, JPG, PNG), THEN THE Upload_Handler SHALL reject the upload before storing and SHALL display a validation error notification to the user via the Notification_Service

### Requirement 4: Document Approval Workflow

**User Story:** As an approver, I want to review and approve or reject pending documents, so that only verified documents are marked as approved in the system.

#### Acceptance Criteria

1. WHILE a document has status Pending, THE DMS SHALL display the document in the approver's review queue, ordered by upload date ascending
2. WHEN an approver approves a document, THE DMS SHALL change the document status from Pending to Approved and record the approver identity and approval timestamp
3. WHEN an approver rejects a document, THE DMS SHALL retain the document status as Pending, record the rejection reason (between 10 and 500 characters), and record the rejecting approver identity and rejection timestamp
4. IF a user without the Approver role attempts an approval or rejection action, THEN THE DMS SHALL deny the action and THE Notification_Service SHALL display an error toast notification indicating insufficient permissions
5. WHEN a document is approved, THE Notification_Service SHALL display a SweetAlert2 toast notification to the document uploader indicating the document has been approved
6. WHEN a document is rejected, THE Notification_Service SHALL display a SweetAlert2 toast notification to the document uploader indicating the document has been rejected
7. IF an approver submits a rejection without providing a reason or with a reason shorter than 10 characters, THEN THE DMS SHALL reject the submission and display a validation error notification

### Requirement 5: Role-Based Access Control

**User Story:** As an administrator, I want to manage user roles and permissions, so that access to documents and system functions is properly controlled.

#### Acceptance Criteria

1. THE RBAC_Module SHALL enforce permissions for document upload, view, download, approve, and delete actions by denying access to the action and hiding restricted UI elements from users who lack the required permission
2. THE RBAC_Module SHALL support assigning multiple roles to a single user, up to a maximum of 10 roles per user, and SHALL resolve permissions using a union (most permissive) strategy where access is granted if any assigned role permits the action
3. WHEN a user without sufficient permissions attempts a restricted action, THE RBAC_Module SHALL deny the action and THE Notification_Service SHALL display a SweetAlert2 toast notification indicating insufficient permissions
4. THE RBAC_Module SHALL allow administrators to create, modify, and delete custom roles with permissions assignable per action (upload, view, download, approve, delete) and per Origin_Code scope
5. THE RBAC_Module SHALL scope document visibility based on user role and associated Origin_Code so that document listing queries, search results, and direct access attempts return only documents whose Origin_Code matches the user's permitted Origin_Codes
6. IF an administrator attempts to delete a role that is currently assigned to one or more users, THEN THE RBAC_Module SHALL prevent the deletion and display an error notification indicating the role is in use
7. WHEN an administrator modifies the permissions of an existing role, THE RBAC_Module SHALL apply the updated permissions to all users holding that role within 5 seconds of the change being saved
8. THE RBAC_Module SHALL include at least one system-defined administrator role that cannot be deleted or have its permissions reduced below full system access

### Requirement 6: Document Search and Retrieval

**User Story:** As a user, I want to search for documents by various metadata fields, so that I can quickly find the documents I need.

#### Acceptance Criteria

1. THE Search_Engine SHALL support filtering by Discipline_Code, Document_Type_Code, Origin_Code, date range (start date and end date), status (Pending or Approved), and uploader
2. WHEN a user types in the search input, THE Search_Engine SHALL wait 1 second after the last keystroke before executing the server-side search query
3. THE Search_Engine SHALL return paginated results with server-side pagination displaying 10 results per page by default, configurable to 25, 50, or 100
4. WHEN a search query matches documents, THE DMS SHALL display results via AJAX without full page reload within 3 seconds of the request being sent
5. THE Search_Engine SHALL support combined filters where all active filter criteria are applied simultaneously using AND logic
6. WHEN no documents match the search criteria, THE DMS SHALL display an empty-state message stating that no documents were found for the given criteria
7. IF the search request fails due to a server error, THEN THE DMS SHALL display an error notification via the Notification_Service and retain the user's current filter selections
8. WHEN a user applies a date range filter, THE Search_Engine SHALL validate that the start date is not after the end date before executing the search

### Requirement 7: Document Listing and Pagination

**User Story:** As a user, I want document listings to be paginated, so that the interface remains responsive regardless of the total document count.

#### Acceptance Criteria

1. THE DMS SHALL display all document listing pages with server-side pagination defaulting to 10 items per page
2. THE DMS SHALL load paginated data via AJAX using jQuery without full page reload
3. THE DMS SHALL allow the user to configure the number of items displayed per page from predefined options (10, 25, 50, 100)
4. WHEN the user navigates between pages, THE DMS SHALL update the document list via AJAX and display a loading indicator until the response is rendered
5. THE DMS SHALL display pagination controls indicating the current page number, total pages, and total document count
6. IF the AJAX request for paginated data fails, THEN THE DMS SHALL display a SweetAlert2 error toast notification and retain the currently displayed page content
7. WHEN the user changes the items-per-page configuration, THE DMS SHALL reset the view to page 1 and reload the document list via AJAX

### Requirement 8: AI-Assisted Document Classification

**User Story:** As a user, I want the system to suggest document classification based on file content, so that I can categorize documents faster and more accurately.

#### Acceptance Criteria

1. WHEN a user uploads a document, THE AI_Service SHALL analyze the document content and return a suggested Discipline_Code (from the 18 defined codes) and Document_Type_Code (from the 32 defined codes) within 30 seconds of the upload completing
2. THE AI_Service SHALL communicate with the endpoint at ai.sumopod.com using the gemini/gemini-2.5-flash-lite model via GuzzleHttp
3. WHEN the AI_Service returns classification suggestions, THE DMS SHALL present the suggested Discipline_Code and Document_Type_Code to the user for explicit confirmation or override before applying them to the document metadata
4. IF the AI_Service is unavailable or fails to respond within 30 seconds, THEN THE DMS SHALL allow the user to proceed with manual classification without interruption and SHALL display a toast notification indicating AI suggestions are unavailable
5. THE AI_Service SHALL extract metadata (title, author, date) from the uploaded document content when possible and present any extracted fields as pre-filled values that the user can confirm or edit
6. IF the AI_Service returns a Discipline_Code or Document_Type_Code that is not in the defined valid codes, THEN THE DMS SHALL discard the invalid suggestion and prompt the user to select classification manually

### Requirement 9: Security Compliance

**User Story:** As a system administrator, I want the application to comply with OWASP Top 10 security standards, so that the system is protected against common web vulnerabilities.

#### Acceptance Criteria

1. THE DMS SHALL validate and sanitize all user inputs using Laravel Form Request validation before processing any create, update, or delete operation
2. THE DMS SHALL protect against SQL injection by using parameterized queries via Eloquent ORM for all database interactions
3. THE DMS SHALL protect against Cross-Site Scripting (XSS) by escaping all output rendered in Blade views using the {{ }} syntax
4. THE DMS SHALL protect against Cross-Site Request Forgery (CSRF) by including CSRF tokens in all state-changing requests (POST, PUT, PATCH, DELETE)
5. THE DMS SHALL enforce authentication for all routes except the login page and redirect unauthenticated users to the login page
6. THE DMS SHALL hash all passwords using bcrypt with a minimum cost factor of 10 before storing them in the database
7. THE DMS SHALL limit file upload size to a maximum of 20 MB per file and validate file MIME types against an allowlist of permitted types (PDF, DOC, DOCX, JPG, PNG) before storing to the File_Storage_Service
8. IF a user submits input that fails Laravel Form Request validation, THEN THE DMS SHALL reject the request and display field-specific error messages indicating which inputs are invalid
9. IF an unauthenticated request is made to a protected route, THEN THE DMS SHALL return an unauthorized response and redirect the user to the login page without exposing protected resource details
10. THE DMS SHALL enforce a maximum login attempt limit of 5 failed attempts per user within a 1-minute window, after which the account SHALL be temporarily locked for 60 seconds

### Requirement 10: User Interface and Experience

**User Story:** As a user, I want all interactions to be smooth and seamless without page reloads, so that I can work efficiently with the document system.

#### Acceptance Criteria

1. THE DMS SHALL execute all create, update, and delete actions via AJAX using jQuery without full page reload
2. WHEN an AJAX action completes successfully, THE Notification_Service SHALL display a SweetAlert2 toast notification indicating success within 500 milliseconds of response receipt
3. IF an AJAX action fails due to server error or network failure, THEN THE Notification_Service SHALL display a SweetAlert2 toast notification indicating the error category (server error, network timeout, or validation failure)
4. WHEN a user initiates a destructive action (delete or reject), THE DMS SHALL display a SweetAlert2 confirmation dialog requiring explicit user confirmation before executing the action
5. IF the user dismisses the confirmation dialog, THEN THE DMS SHALL cancel the destructive action and preserve the current state without changes
6. WHEN an asynchronous operation begins, THE DMS SHALL display a loading indicator within 200 milliseconds and remove it within 500 milliseconds after the operation completes or fails
7. THE DMS SHALL present a responsive layout that adapts to viewport widths from 768px (tablet) to 1920px (desktop) without horizontal scrolling or content overflow
8. THE DMS SHALL auto-dismiss success toast notifications after 3 seconds and error toast notifications after 5 seconds

### Requirement 11: Architecture Compliance

**User Story:** As a developer, I want the application to follow Laravel best practices with Repository Service Pattern, so that the codebase is maintainable and testable.

#### Acceptance Criteria

1. THE DMS SHALL implement the Repository Service Pattern where each Controller delegates business logic to a Service class, and each Service class delegates data access to a Repository class, resulting in no direct Eloquent queries within Controllers or Service classes outside of Repositories
2. THE DMS SHALL use Laravel migrations for all database schema changes, with each migration containing both an up() and down() method to support rollback
3. THE DMS SHALL define Eloquent models for all database entities with relationships declared using Laravel relationship methods (hasOne, hasMany, belongsTo, belongsToMany, morphMany) and no raw SQL queries outside of Repositories
4. THE DMS SHALL use Laravel Form Request classes for input validation on all store and update operations, with validation rules defined in the rules() method and authorization logic in the authorize() method
5. THE DMS SHALL organize code following Laravel conventions with dedicated directories: Controllers in app/Http/Controllers, Models in app/Models, Repositories in app/Repositories, Services in app/Services, and Form Requests in app/Http/Requests
6. THE DMS SHALL bind all Repository interfaces to their implementations in a Laravel Service Provider, enabling dependency injection and allowing substitution for unit testing

### Requirement 12: Multi-Subsidiary Support

**User Story:** As a corporate administrator, I want the system to support all Yatika Corp subsidiaries, so that each subsidiary can manage their own documents within the unified system.

#### Acceptance Criteria

1. THE DMS SHALL maintain a registry of all companies in the Yatika Corp group, storing for each company: a unique Origin_Code (2–4 uppercase letters), company legal name, and active/inactive status
2. THE DMS SHALL allow administrators to add, modify (name and Origin_Code), and deactivate subsidiary companies, supporting a maximum of 50 registered subsidiaries
3. IF a subsidiary is deactivated, THEN THE DMS SHALL prevent new document uploads under that subsidiary's Origin_Code while retaining all existing documents and their metadata unchanged
4. WHEN a user uploads a document, THE DMS SHALL associate it with the Origin_Code of the subsidiary to which the user is assigned in the RBAC_Module
5. THE DMS SHALL support cross-subsidiary document search for users who hold a role with explicit cross-subsidiary view permission as defined in the RBAC_Module
6. THE DMS SHALL generate document number sequences independently per subsidiary and Discipline_Code combination, each sequence ranging from 001 to 999
7. IF the sequence for a given subsidiary and Discipline_Code combination reaches 999, THEN THE DMS SHALL reject the upload and display an error notification indicating the sequence limit has been reached

### Requirement 13: Document Number Parsing and Display

**User Story:** As a user, I want to view document numbers in a structured, readable format and have the system parse document numbers correctly, so that I can understand document classification at a glance.

#### Acceptance Criteria

1. WHEN a hyphen-delimited string with exactly 4 segments is provided, THE DMS SHALL parse it as a General_Document number into its constituent segments (Discipline, Type, Origin, Number) and validate each segment against its defined code set
2. WHEN a hyphen-delimited string with exactly 6 segments is provided, THE DMS SHALL parse it as a Technical_Document number into its constituent segments (Project, Discipline, Type, System/Area, Origin, Number) and validate each segment against its defined code set
3. THE DMS SHALL format parsed document numbers back into their hyphen-delimited canonical string representation preserving the original segment order
4. WHEN a valid document number string is parsed and then formatted, THE DMS SHALL produce an output string identical to the original input
5. IF a document number string does not contain exactly 4 or 6 hyphen-delimited segments, THEN THE DMS SHALL return a parsing error indicating the expected segment count
6. IF a document number string contains a segment that does not match its expected code set or format (e.g., Number segment is not a 3-digit zero-padded integer, Discipline_Code is not one of the 18 defined codes), THEN THE DMS SHALL return a parsing error identifying the invalid segment by position and name
