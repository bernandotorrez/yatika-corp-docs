<?php

namespace App\Services;

use App\Exceptions\DocumentNumberParsingException;
use App\Exceptions\InvalidCodeException;
use App\Exceptions\SequenceExhaustedException;
use App\Models\Company;
use App\Models\DisciplineCode;
use App\Models\DocumentTypeCode;
use App\Models\NumberSequence;
use App\Models\Project;
use App\Models\SystemAreaCode;
use App\Services\Interfaces\NumberGeneratorServiceInterface;
use App\ValueObjects\DocumentNumber;
use Illuminate\Support\Facades\DB;

class NumberGeneratorService implements NumberGeneratorServiceInterface
{
    /**
     * Discipline codes - loaded from DB, cached for request lifecycle.
     */
    private ?array $disciplineCodes = null;

    /**
     * Document type codes - loaded from DB, cached for request lifecycle.
     */
    private ?array $documentTypeCodes = null;

    /**
     * System area codes - loaded from DB, cached for request lifecycle.
     */
    private ?array $systemAreaCodes = null;

    /**
     * Get valid discipline codes from master data, falling back to built-in constants.
     */
    public function getDisciplineCodes(): array
    {
        if ($this->disciplineCodes === null) {
            $codes = DisciplineCode::where('is_active', true)
                ->pluck('code')
                ->toArray();
            $this->disciplineCodes = !empty($codes) ? $codes : self::DISCIPLINE_CODES;
        }
        return $this->disciplineCodes;
    }

    /**
     * Get valid document type codes from master data, falling back to built-in constants.
     */
    public function getDocumentTypeCodes(): array
    {
        if ($this->documentTypeCodes === null) {
            $codes = DocumentTypeCode::where('is_active', true)
                ->pluck('code')
                ->toArray();
            $this->documentTypeCodes = !empty($codes) ? $codes : self::DOCUMENT_TYPE_CODES;
        }
        return $this->documentTypeCodes;
    }

    /**
     * Get valid system area codes from master data, falling back to built-in constants.
     */
    public function getSystemAreaCodes(): array
    {
        if ($this->systemAreaCodes === null) {
            $codes = SystemAreaCode::where('is_active', true)
                ->pluck('code')
                ->toArray();
            $this->systemAreaCodes = !empty($codes) ? $codes : self::SYSTEM_AREA_CODES;
        }
        return $this->systemAreaCodes;
    }

    /**
     * Legacy constants for backward compatibility with tests.
     * @deprecated Use getDisciplineCodes() instead
     */
    public const DISCIPLINE_CODES = [
        'AP', 'AU', 'CD', 'CS', 'EL', 'EN', 'GE', 'GM',
        'HS', 'IC', 'ME', 'NC', 'PE', 'PL', 'PM', 'QA', 'TD', 'VD',
    ];

    /**
     * @deprecated Use getDocumentTypeCodes() instead
     */
    public const DOCUMENT_TYPE_CODES = [
        'BR', 'CA', 'CC', 'CE', 'CH', 'CL', 'CM', 'CT',
        'DE', 'DG', 'DR', 'DS', 'EV', 'FO', 'IN', 'LP',
        'LS', 'MA', 'MM', 'OS', 'PC', 'PL', 'PR', 'PT',
        'RE', 'RP', 'RQ', 'SL', 'SP', 'ST', 'TS',
    ];

    /**
     * @deprecated Use getSystemAreaCodes() instead
     */
    public const SYSTEM_AREA_CODES = [
        '0000',
        '1000', '1100', '1200', '1300', '1400', '1500', '1600', '1700', '1800', '1900',
        '2000', '2100', '2200', '2300', '2400', '2500', '2600', '2700', '2800', '2900',
        '3000', '3100', '3200', '3300', '3400', '3500', '3600', '3700', '3800', '3900',
        '4000', '4100', '4200', '4300', '4400', '4500', '4600', '4700', '4800', '4900',
        '5000', '5100', '5200', '5300', '5400', '5500', '5600', '5700', '5800', '5900',
        '6000', '6100', '6200', '6300', '6400', '6500', '6600', '6700', '6800', '6900',
        '7000', '7100', '7200', '7300', '7400', '7500', '7600', '7700', '7800', '7900',
        '8000', '8100', '8200', '8300', '8400', '8500', '8600', '8700', '8800', '8900',
        '9000', '9100', '9200', '9300', '9400', '9500', '9600',
    ];

    /**
     * {@inheritdoc}
     */
    public function generateGeneralNumber(string $discipline, string $type, string $origin): string
    {
        $discipline = strtoupper(trim($discipline));
        $type = strtoupper(trim($type));
        $origin = strtoupper(trim($origin));

        $this->validateDisciplineCode($discipline);
        $this->validateDocumentTypeCode($type);
        $this->validateOriginCode($origin);

        $scopeKey = "{$discipline}-{$origin}";
        $number = $this->getNextSequenceNumber($scopeKey, $discipline, $origin);

        return "{$discipline}-{$type}-{$origin}-{$number}";
    }

    /**
     * {@inheritdoc}
     */
    public function generateTechnicalNumber(string $project, string $discipline, string $type, string $area, string $origin): string
    {
        $this->validateProjectCode($project);
        $this->validateDisciplineCode($discipline);
        $this->validateDocumentTypeCode($type);
        $this->validateSystemAreaCode($area);
        $this->validateOriginCode($origin);

        $scopeKey = "{$project}-{$discipline}";
        $number = $this->getNextSequenceNumber($scopeKey, $discipline, $origin);

        return "{$project}-{$discipline}-{$type}-{$area}-{$origin}-{$number}";
    }

    /**
     * {@inheritdoc}
     *
     * @return DocumentNumber
     * @throws DocumentNumberParsingException
     */
    public function parseDocumentNumber(string $documentNumber): DocumentNumber
    {
        $segments = explode('-', $documentNumber);
        $count = count($segments);

        if ($count !== 4 && $count !== 6) {
            throw DocumentNumberParsingException::invalidSegmentCount($count);
        }

        if ($count === 4) {
            return $this->parseGeneralDocumentNumber($segments);
        }

        return $this->parseTechnicalDocumentNumber($segments);
    }

    /**
     * {@inheritdoc}
     *
     * @param DocumentNumber|array $segments
     */
    public function formatDocumentNumber(DocumentNumber|array $segments): string
    {
        if ($segments instanceof DocumentNumber) {
            return implode('-', $segments->segments());
        }

        return implode('-', $segments);
    }

    /**
     * Parse a 4-segment general document number.
     *
     * @param array $segments
     * @return DocumentNumber
     * @throws DocumentNumberParsingException
     */
    private function parseGeneralDocumentNumber(array $segments): DocumentNumber
    {
        [$discipline, $type, $origin, $number] = $segments;

        $this->validateSegment($discipline, 'Discipline', 1, $this->getDisciplineCodes());
        $this->validateSegment($type, 'Type', 2, $this->getDocumentTypeCodes());
        $this->validateOriginSegment($origin, 3);
        $this->validateNumberSegment($number, 4);

        return DocumentNumber::general($discipline, $type, $origin, $number);
    }

    /**
     * Parse a 6-segment technical document number.
     *
     * @param array $segments
     * @return DocumentNumber
     * @throws DocumentNumberParsingException
     */
    private function parseTechnicalDocumentNumber(array $segments): DocumentNumber
    {
        [$project, $discipline, $type, $systemArea, $origin, $number] = $segments;

        $this->validateProjectSegment($project, 1);
        $this->validateSegment($discipline, 'Discipline', 2, $this->getDisciplineCodes());
        $this->validateSegment($type, 'Type', 3, $this->getDocumentTypeCodes());
        $this->validateSegment($systemArea, 'System/Area', 4, $this->getSystemAreaCodes());
        $this->validateOriginSegment($origin, 5);
        $this->validateNumberSegment($number, 6);

        return DocumentNumber::technical($project, $discipline, $type, $systemArea, $origin, $number);
    }

    /**
     * Validate a segment against a set of valid codes.
     */
    private function validateSegment(string $value, string $name, int $position, array $validCodes): void
    {
        if (!in_array($value, $validCodes, true)) {
            throw DocumentNumberParsingException::invalidSegment($position, $name, $value);
        }
    }

    /**
     * Validate the Origin segment (2-4 uppercase letters, must be a registered company).
     */
    private function validateOriginSegment(string $value, int $position): void
    {
        if (!preg_match('/^[A-Z]{2,4}$/', $value)) {
            throw DocumentNumberParsingException::invalidSegment($position, 'Origin', $value);
        }

        $exists = Company::where('origin_code', $value)->exists();
        if (!$exists) {
            throw DocumentNumberParsingException::invalidSegment($position, 'Origin', $value);
        }
    }

    /**
     * Validate the Project segment against registered projects.
     */
    private function validateProjectSegment(string $value, int $position): void
    {
        $exists = Project::where('code', $value)->exists();
        if (!$exists) {
            throw DocumentNumberParsingException::invalidSegment($position, 'Project', $value);
        }
    }

    /**
     * Validate the Number segment (3-digit zero-padded, 001-999).
     */
    private function validateNumberSegment(string $value, int $position): void
    {
        if (!preg_match('/^\d{3}$/', $value)) {
            throw DocumentNumberParsingException::invalidSegment($position, 'Number', $value);
        }

        $intValue = (int) $value;
        if ($intValue < 1 || $intValue > 999) {
            throw DocumentNumberParsingException::invalidSegment($position, 'Number', $value);
        }
    }

    /**
     * Validate Discipline_Code against master data.
     */
    private function validateDisciplineCode(string $code): void
    {
        if (!in_array($code, $this->getDisciplineCodes(), true)) {
            throw new InvalidCodeException('Discipline_Code', $code);
        }
    }

    /**
     * Validate Document_Type_Code against master data.
     */
    private function validateDocumentTypeCode(string $code): void
    {
        if (!in_array($code, $this->getDocumentTypeCodes(), true)) {
            throw new InvalidCodeException('Document_Type_Code', $code);
        }
    }

    /**
     * Validate Origin_Code against registered active companies.
     */
    private function validateOriginCode(string $code): void
    {
        $exists = Company::where('origin_code', $code)->where('status', 'active')->exists();
        if (!$exists) {
            throw new InvalidCodeException('Origin_Code', $code);
        }
    }

    /**
     * Validate Project code against registered projects.
     */
    private function validateProjectCode(string $code): void
    {
        $exists = Project::where('code', $code)->exists();
        if (!$exists) {
            throw new InvalidCodeException('Project_Code', $code);
        }
    }

    /**
     * Validate System_Area_Code against master data.
     */
    private function validateSystemAreaCode(string $code): void
    {
        if (!in_array($code, $this->getSystemAreaCodes(), true)) {
            throw new InvalidCodeException('System_Area_Code', $code);
        }
    }

    /**
     * Get the next sequence number with pessimistic locking.
     */
    private function getNextSequenceNumber(string $scopeKey, string $discipline, string $origin): string
    {
        return DB::transaction(function () use ($scopeKey, $discipline, $origin) {
            $sequence = NumberSequence::where('scope_key', $scopeKey)
                ->where('discipline_code', $discipline)
                ->where('origin_code', $origin)
                ->lockForUpdate()
                ->first();

            if ($sequence && $sequence->current_number >= 999) {
                throw new SequenceExhaustedException($scopeKey, $discipline);
            }

            $nextNumber = $sequence ? $sequence->current_number + 1 : 1;

            NumberSequence::updateOrCreate(
                [
                    'scope_key' => $scopeKey,
                    'discipline_code' => $discipline,
                    'origin_code' => $origin,
                ],
                [
                    'current_number' => $nextNumber,
                ]
            );

            return str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        });
    }
}
