<?php

namespace App\Services;

use App\Services\Interfaces\AIClassificationServiceInterface;
use App\ValueObjects\ClassificationSuggestion;
use App\ValueObjects\MetadataExtraction;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class AIClassificationService implements AIClassificationServiceInterface
{
    private const TIMEOUT_SECONDS = 30;

    private const AI_ENDPOINT = 'https://ai.sumopod.com';

    private const AI_MODEL = 'gemini/gemini-2.5-flash-lite';

    private const VALID_DISCIPLINE_CODES = [
        'AP', 'AU', 'CD', 'CS', 'EL', 'EN', 'GE', 'GM',
        'HS', 'IC', 'ME', 'NC', 'PE', 'PL', 'PM', 'QA', 'TD', 'VD',
    ];

    private const VALID_DOCUMENT_TYPE_CODES = [
        'BR', 'CA', 'CC', 'CE', 'CH', 'CL', 'CM', 'CT',
        'DE', 'DG', 'DR', 'DS', 'EV', 'FO', 'IN', 'LP',
        'LS', 'MA', 'MM', 'OS', 'PC', 'PL', 'PR', 'PT',
        'RE', 'RP', 'RQ', 'SL', 'SP', 'ST', 'TS',
    ];
    private Client $client;

    public function __construct(?Client $client = null)
    {
        $this->client = $client ?? new Client([
            'base_uri' => self::AI_ENDPOINT,
            'timeout' => self::TIMEOUT_SECONDS,
            'connect_timeout' => self::TIMEOUT_SECONDS,
        ]);
    }

    /**
     * Classify document content and suggest Discipline_Code and Document_Type_Code.
     */
    public function classify(string $fileContent): array
    {
        try {
            $response = $this->client->post('/v1/chat/completions', [
                'json' => [
                    'model' => self::AI_MODEL,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $this->getClassificationPrompt(),
                        ],
                        [
                            'role' => 'user',
                            'content' => $fileContent,
                        ],
                    ],
                    'temperature' => 0.1,
                ],
            ]);

            $body = json_decode($response->getBody()->getContents(), true);
            $content = $body['choices'][0]['message']['content'] ?? null;

            if (! $content) {
                return $this->buildClassificationResponse(ClassificationSuggestion::invalid());
            }

            $parsed = json_decode($content, true);

            if (! is_array($parsed)) {
                return $this->buildClassificationResponse(ClassificationSuggestion::invalid());
            }

            $disciplineCode = strtoupper(trim($parsed['discipline_code'] ?? ''));
            $documentTypeCode = strtoupper(trim($parsed['document_type_code'] ?? ''));

            // Validate codes against defined valid sets
            if (! $this->isValidDisciplineCode($disciplineCode) || ! $this->isValidDocumentTypeCode($documentTypeCode)) {
                Log::info('AI classification returned invalid codes', [
                    'discipline_code' => $disciplineCode,
                    'document_type_code' => $documentTypeCode,
                ]);

                return $this->buildClassificationResponse(ClassificationSuggestion::invalid());
            }

            $suggestion = ClassificationSuggestion::valid($disciplineCode, $documentTypeCode);

            return $this->buildClassificationResponse($suggestion);
        } catch (ConnectException $e) {
            Log::warning('AI classification service connection timeout', ['error' => $e->getMessage()]);

            return $this->buildClassificationResponse(ClassificationSuggestion::invalid());
        } catch (RequestException $e) {
            Log::warning('AI classification service request failed', ['error' => $e->getMessage()]);

            return $this->buildClassificationResponse(ClassificationSuggestion::invalid());
        } catch (\Throwable $e) {
            Log::error('AI classification service unexpected error', ['error' => $e->getMessage()]);

            return $this->buildClassificationResponse(ClassificationSuggestion::invalid());
        }
    }

    /**
     * Extract metadata (title, author, date) from document content.
     */
    public function extractMetadata(string $fileContent): array
    {
        try {
            $response = $this->client->post('/v1/chat/completions', [
                'json' => [
                    'model' => self::AI_MODEL,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $this->getMetadataExtractionPrompt(),
                        ],
                        [
                            'role' => 'user',
                            'content' => $fileContent,
                        ],
                    ],
                    'temperature' => 0.1,
                ],
            ]);

            $body = json_decode($response->getBody()->getContents(), true);
            $content = $body['choices'][0]['message']['content'] ?? null;

            if (! $content) {
                return $this->buildMetadataResponse(MetadataExtraction::empty());
            }

            $parsed = json_decode($content, true);

            if (! is_array($parsed)) {
                return $this->buildMetadataResponse(MetadataExtraction::empty());
            }

            $title = isset($parsed['title']) && is_string($parsed['title']) ? trim($parsed['title']) : null;
            $author = isset($parsed['author']) && is_string($parsed['author']) ? trim($parsed['author']) : null;
            $date = isset($parsed['date']) && is_string($parsed['date']) ? trim($parsed['date']) : null;

            // Discard empty strings
            $title = $title !== '' ? $title : null;
            $author = $author !== '' ? $author : null;
            $date = $date !== '' ? $date : null;

            $extraction = new MetadataExtraction(
                title: $title,
                author: $author,
                date: $date,
            );

            return $this->buildMetadataResponse($extraction);
        } catch (ConnectException $e) {
            Log::warning('AI metadata extraction service connection timeout', ['error' => $e->getMessage()]);

            return $this->buildMetadataResponse(MetadataExtraction::empty());
        } catch (RequestException $e) {
            Log::warning('AI metadata extraction service request failed', ['error' => $e->getMessage()]);

            return $this->buildMetadataResponse(MetadataExtraction::empty());
        } catch (\Throwable $e) {
            Log::error('AI metadata extraction service unexpected error', ['error' => $e->getMessage()]);

            return $this->buildMetadataResponse(MetadataExtraction::empty());
        }
    }

    /**
     * Check if a discipline code is valid against the built-in constant list.
     * Falls back to DB lookup only when master data has been seeded.
     */
    private function isValidDisciplineCode(string $code): bool
    {
        // First check against built-in constants (always available)
        if (in_array($code, self::VALID_DISCIPLINE_CODES, true)) {
            return true;
        }

        // Also check DB for any custom codes added via master data management
        try {
            return \App\Models\DisciplineCode::where('code', $code)->where('is_active', true)->exists();
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Check if a document type code is valid against the built-in constant list.
     * Falls back to DB lookup only when master data has been seeded.
     */
    private function isValidDocumentTypeCode(string $code): bool
    {
        // First check against built-in constants (always available)
        if (in_array($code, self::VALID_DOCUMENT_TYPE_CODES, true)) {
            return true;
        }

        // Also check DB for any custom codes added via master data management
        try {
            return \App\Models\DocumentTypeCode::where('code', $code)->where('is_active', true)->exists();
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Build classification response array from suggestion.
     */
    private function buildClassificationResponse(ClassificationSuggestion $suggestion): array
    {
        return [
            'discipline_code' => $suggestion->disciplineCode,
            'document_type_code' => $suggestion->documentTypeCode,
            'is_valid' => $suggestion->isValid,
        ];
    }

    /**
     * Build metadata response array from extraction.
     */
    private function buildMetadataResponse(MetadataExtraction $extraction): array
    {
        return [
            'title' => $extraction->title,
            'author' => $extraction->author,
            'date' => $extraction->date,
        ];
    }

    /**
     * Get the system prompt for document classification.
     */
    private function getClassificationPrompt(): string
    {
        $disciplines = implode(', ', self::VALID_DISCIPLINE_CODES);
        $types = implode(', ', self::VALID_DOCUMENT_TYPE_CODES);

        return <<<PROMPT
You are a document classification assistant. Analyze the provided document content and suggest the most appropriate classification codes.

You MUST respond with a JSON object containing exactly these fields:
- "discipline_code": One of the following codes: {$disciplines}
- "document_type_code": One of the following codes: {$types}

Discipline codes represent:
AP=Apparatus, AU=Automation, CD=Civil Design, CS=Civil Structural, EL=Electrical, EN=Environmental, GE=General, GM=Geomechanical, HS=Health & Safety, IC=Instrumentation & Control, ME=Mechanical, NC=Non-Conformance, PE=Process Engineering, PL=Planning, PM=Project Management, QA=Quality Assurance, TD=Technical Drawing, VD=Vendor Documentation

Document type codes represent:
BR=Brochure, CA=Calculation, CC=Certificate of Compliance, CE=Certificate, CH=Checklist, CL=Correspondence Letter, CM=Commissioning, CT=Contract, DE=Design, DG=Diagram, DR=Drawing, DS=Datasheet, EV=Evaluation, FO=Form, IN=Instruction, LP=Layout Plan, LS=List/Schedule, MA=Manual, MM=Meeting Minutes, OS=Operating Standard, PC=Procedure, PL=Plan, PR=Progress Report, PT=Protocol, RE=Report, RP=Repair, RQ=Requisition, SL=Supplier List, SP=Specification, ST=Standard, TS=Test Sheet

Respond ONLY with the JSON object, no additional text.
PROMPT;
    }

    /**
     * Get the system prompt for metadata extraction.
     */
    private function getMetadataExtractionPrompt(): string
    {
        return <<<PROMPT
You are a document metadata extraction assistant. Analyze the provided document content and extract the following metadata if present.

You MUST respond with a JSON object containing exactly these fields:
- "title": The document title (string or null if not found)
- "author": The document author name (string or null if not found)
- "date": The document date in YYYY-MM-DD format (string or null if not found)

If a field cannot be determined from the content, set it to null.
Respond ONLY with the JSON object, no additional text.
PROMPT;
    }
}
