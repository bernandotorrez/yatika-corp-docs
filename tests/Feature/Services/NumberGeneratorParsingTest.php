<?php

use App\Exceptions\DocumentNumberParsingException;
use App\Models\Company;
use App\Models\Project;
use App\Services\NumberGeneratorService;
use App\ValueObjects\DocumentNumber;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Seed test companies
    Company::create(['origin_code' => 'YTKC', 'legal_name' => 'PT Yatika Corporindo Tama', 'status' => 'active']);
    Company::create(['origin_code' => 'NSTT', 'legal_name' => 'PT Nusantara Thermal', 'status' => 'active']);
    Company::create(['origin_code' => 'PRSS', 'legal_name' => 'PT Prakarsa Sejahtera', 'status' => 'active']);
    Company::create(['origin_code' => 'TMRI', 'legal_name' => 'PT Tamaris Indonesia', 'status' => 'active']);
    Company::create(['origin_code' => 'MBID', 'legal_name' => 'PT Mabindo Jaya', 'status' => 'active']);

    // Seed test project
    Project::create(['code' => 'RKEF', 'name' => 'RKEF Project', 'company_id' => 1]);

    $this->service = new NumberGeneratorService();
});

// --- parseDocumentNumber tests ---

it('parses a valid general document number (4 segments)', function () {
    $result = $this->service->parseDocumentNumber('GE-DE-YTKC-005');

    expect($result)->toBeInstanceOf(DocumentNumber::class);
    expect($result->category)->toBe('general');
    expect($result->discipline)->toBe('GE');
    expect($result->type)->toBe('DE');
    expect($result->origin)->toBe('YTKC');
    expect($result->number)->toBe('005');
    expect($result->project)->toBeNull();
    expect($result->systemArea)->toBeNull();
});

it('parses a valid technical document number (6 segments)', function () {
    $result = $this->service->parseDocumentNumber('RKEF-PE-DR-4400-NSTT-345');

    expect($result)->toBeInstanceOf(DocumentNumber::class);
    expect($result->category)->toBe('technical');
    expect($result->project)->toBe('RKEF');
    expect($result->discipline)->toBe('PE');
    expect($result->type)->toBe('DR');
    expect($result->systemArea)->toBe('4400');
    expect($result->origin)->toBe('NSTT');
    expect($result->number)->toBe('345');
});

it('throws error for invalid segment count (less than 4)', function () {
    $this->service->parseDocumentNumber('GE-DE-YTKC');
})->throws(DocumentNumberParsingException::class, 'must have exactly 4 or 6 segments, got 3');

it('throws error for invalid segment count (5 segments)', function () {
    $this->service->parseDocumentNumber('GE-DE-YTKC-005-XX');
})->throws(DocumentNumberParsingException::class, 'must have exactly 4 or 6 segments, got 5');

it('throws error for invalid segment count (more than 6)', function () {
    $this->service->parseDocumentNumber('A-B-C-D-E-F-G');
})->throws(DocumentNumberParsingException::class, 'must have exactly 4 or 6 segments, got 7');

it('throws error for invalid discipline code in general format', function () {
    try {
        $this->service->parseDocumentNumber('XX-DE-YTKC-005');
    } catch (DocumentNumberParsingException $e) {
        expect($e->getSegmentPosition())->toBe(1);
        expect($e->getSegmentName())->toBe('Discipline');
        return;
    }
    $this->fail('Expected DocumentNumberParsingException was not thrown');
});

it('throws error for invalid type code in general format', function () {
    try {
        $this->service->parseDocumentNumber('GE-ZZ-YTKC-005');
    } catch (DocumentNumberParsingException $e) {
        expect($e->getSegmentPosition())->toBe(2);
        expect($e->getSegmentName())->toBe('Type');
        return;
    }
    $this->fail('Expected DocumentNumberParsingException was not thrown');
});

it('throws error for invalid origin code in general format', function () {
    try {
        $this->service->parseDocumentNumber('GE-DE-ZZZZ-005');
    } catch (DocumentNumberParsingException $e) {
        expect($e->getSegmentPosition())->toBe(3);
        expect($e->getSegmentName())->toBe('Origin');
        return;
    }
    $this->fail('Expected DocumentNumberParsingException was not thrown');
});

it('throws error for invalid number segment in general format', function () {
    try {
        $this->service->parseDocumentNumber('GE-DE-YTKC-000');
    } catch (DocumentNumberParsingException $e) {
        expect($e->getSegmentPosition())->toBe(4);
        expect($e->getSegmentName())->toBe('Number');
        return;
    }
    $this->fail('Expected DocumentNumberParsingException was not thrown');
});

it('throws error for non-numeric number segment', function () {
    try {
        $this->service->parseDocumentNumber('GE-DE-YTKC-ABC');
    } catch (DocumentNumberParsingException $e) {
        expect($e->getSegmentPosition())->toBe(4);
        expect($e->getSegmentName())->toBe('Number');
        return;
    }
    $this->fail('Expected DocumentNumberParsingException was not thrown');
});

it('throws error for invalid project code in technical format', function () {
    try {
        $this->service->parseDocumentNumber('ZZZZ-PE-DR-4400-NSTT-345');
    } catch (DocumentNumberParsingException $e) {
        expect($e->getSegmentPosition())->toBe(1);
        expect($e->getSegmentName())->toBe('Project');
        return;
    }
    $this->fail('Expected DocumentNumberParsingException was not thrown');
});

it('throws error for invalid system area code in technical format', function () {
    try {
        $this->service->parseDocumentNumber('RKEF-PE-DR-9999-NSTT-345');
    } catch (DocumentNumberParsingException $e) {
        expect($e->getSegmentPosition())->toBe(4);
        expect($e->getSegmentName())->toBe('System/Area');
        return;
    }
    $this->fail('Expected DocumentNumberParsingException was not thrown');
});

// --- formatDocumentNumber tests ---

it('formats a general document number back to string', function () {
    $docNumber = DocumentNumber::general('GE', 'DE', 'YTKC', '005');
    $result = $this->service->formatDocumentNumber($docNumber);

    expect($result)->toBe('GE-DE-YTKC-005');
});

it('formats a technical document number back to string', function () {
    $docNumber = DocumentNumber::technical('RKEF', 'PE', 'DR', '4400', 'NSTT', '345');
    $result = $this->service->formatDocumentNumber($docNumber);

    expect($result)->toBe('RKEF-PE-DR-4400-NSTT-345');
});

// --- Round-trip tests ---

it('round-trips a valid general document number', function () {
    $input = 'GE-DE-YTKC-005';
    $parsed = $this->service->parseDocumentNumber($input);
    $formatted = $this->service->formatDocumentNumber($parsed);

    expect($formatted)->toBe($input);
});

it('round-trips a valid technical document number', function () {
    $input = 'RKEF-PE-DR-4400-NSTT-345';
    $parsed = $this->service->parseDocumentNumber($input);
    $formatted = $this->service->formatDocumentNumber($parsed);

    expect($formatted)->toBe($input);
});
