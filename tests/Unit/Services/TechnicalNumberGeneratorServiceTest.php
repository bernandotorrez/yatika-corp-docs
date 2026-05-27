<?php

namespace Tests\Unit\Services;

use App\Exceptions\InvalidCodeException;
use App\Exceptions\SequenceExhaustedException;
use App\Models\Company;
use App\Models\NumberSequence;
use App\Models\Project;
use App\Services\NumberGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechnicalNumberGeneratorServiceTest extends TestCase
{
    use RefreshDatabase;

    private NumberGeneratorService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(NumberGeneratorService::class);

        // Create an active company for origin validation
        $company = Company::create([
            'origin_code' => 'YTKC',
            'legal_name' => 'Yatika Corp',
            'status' => 'active',
        ]);

        // Create a registered project
        Project::create([
            'code' => 'RKEF',
            'name' => 'RKEF Project',
            'company_id' => $company->id,
        ]);
    }

    // --- Format and basic generation ---

    public function test_generates_technical_number_with_correct_6_segment_format(): void
    {
        $result = $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '4400', 'YTKC');

        $this->assertSame('RKEF-PE-DR-4400-YTKC-001', $result);
    }

    public function test_technical_number_segments_match_inputs(): void
    {
        $result = $this->service->generateTechnicalNumber('RKEF', 'EL', 'SP', '1000', 'YTKC');

        $segments = explode('-', $result);
        $this->assertCount(6, $segments);
        $this->assertSame('RKEF', $segments[0]);
        $this->assertSame('EL', $segments[1]);
        $this->assertSame('SP', $segments[2]);
        $this->assertSame('1000', $segments[3]);
        $this->assertSame('YTKC', $segments[4]);
        $this->assertSame('001', $segments[5]);
    }

    // --- Sequential numbering scoped by project + discipline ---

    public function test_generates_sequential_numbers_within_same_project_discipline(): void
    {
        $first = $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '4400', 'YTKC');
        $second = $this->service->generateTechnicalNumber('RKEF', 'PE', 'SP', '1000', 'YTKC');

        $this->assertSame('RKEF-PE-DR-4400-YTKC-001', $first);
        $this->assertSame('RKEF-PE-SP-1000-YTKC-002', $second);
    }

    public function test_different_disciplines_in_same_project_have_separate_sequences(): void
    {
        $first = $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '4400', 'YTKC');
        $second = $this->service->generateTechnicalNumber('RKEF', 'EL', 'DR', '4400', 'YTKC');

        $this->assertSame('RKEF-PE-DR-4400-YTKC-001', $first);
        $this->assertSame('RKEF-EL-DR-4400-YTKC-001', $second);
    }

    public function test_different_projects_have_separate_sequences(): void
    {
        $company = Company::first();
        Project::create([
            'code' => 'SMLT',
            'name' => 'Smelter Project',
            'company_id' => $company->id,
        ]);

        $first = $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '4400', 'YTKC');
        $second = $this->service->generateTechnicalNumber('SMLT', 'PE', 'DR', '4400', 'YTKC');

        $this->assertSame('RKEF-PE-DR-4400-YTKC-001', $first);
        $this->assertSame('SMLT-PE-DR-4400-YTKC-001', $second);
    }

    // --- Project code validation ---

    public function test_throws_exception_for_unregistered_project_code(): void
    {
        $this->expectException(InvalidCodeException::class);
        $this->expectExceptionMessage("Invalid Project_Code code: 'FAKE'");

        $this->service->generateTechnicalNumber('FAKE', 'PE', 'DR', '4400', 'YTKC');
    }

    // --- Discipline code validation ---

    public function test_throws_exception_for_invalid_discipline_code(): void
    {
        $this->expectException(InvalidCodeException::class);
        $this->expectExceptionMessage("Invalid Discipline_Code code: 'XX'");

        $this->service->generateTechnicalNumber('RKEF', 'XX', 'DR', '4400', 'YTKC');
    }

    public function test_accepts_all_valid_discipline_codes(): void
    {
        foreach (NumberGeneratorService::DISCIPLINE_CODES as $code) {
            $result = $this->service->generateTechnicalNumber('RKEF', $code, 'DR', '4400', 'YTKC');
            $segments = explode('-', $result);
            $this->assertSame($code, $segments[1]);
        }
    }

    // --- Document type code validation ---

    public function test_throws_exception_for_invalid_document_type_code(): void
    {
        $this->expectException(InvalidCodeException::class);
        $this->expectExceptionMessage("Invalid Document_Type_Code code: 'ZZ'");

        $this->service->generateTechnicalNumber('RKEF', 'PE', 'ZZ', '4400', 'YTKC');
    }

    // --- System/Area code validation ---

    public function test_throws_exception_for_invalid_system_area_code(): void
    {
        $this->expectException(InvalidCodeException::class);
        $this->expectExceptionMessage("Invalid System_Area_Code code: '1234'");

        $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '1234', 'YTKC');
    }

    public function test_accepts_area_code_0000(): void
    {
        $result = $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '0000', 'YTKC');

        $segments = explode('-', $result);
        $this->assertSame('0000', $segments[3]);
    }

    public function test_accepts_valid_area_codes_in_1000_to_9600_series(): void
    {
        $samplCodes = ['1000', '2500', '5000', '7700', '9600'];

        foreach ($samplCodes as $areaCode) {
            $result = $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', $areaCode, 'YTKC');
            $segments = explode('-', $result);
            $this->assertSame($areaCode, $segments[3]);
        }
    }

    public function test_rejects_area_code_above_9600(): void
    {
        $this->expectException(InvalidCodeException::class);

        $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '9700', 'YTKC');
    }

    public function test_rejects_non_multiple_of_100_area_code(): void
    {
        $this->expectException(InvalidCodeException::class);

        $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '1050', 'YTKC');
    }

    // --- Origin code validation ---

    public function test_throws_exception_for_inactive_origin_code(): void
    {
        Company::create([
            'origin_code' => 'DEAD',
            'legal_name' => 'Inactive Corp',
            'status' => 'inactive',
        ]);

        $this->expectException(InvalidCodeException::class);
        $this->expectExceptionMessage("Invalid Origin_Code code: 'DEAD'");

        $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '4400', 'DEAD');
    }

    public function test_throws_exception_for_unregistered_origin_code(): void
    {
        $this->expectException(InvalidCodeException::class);

        $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '4400', 'NOPE');
    }

    // --- Sequence exhaustion ---

    public function test_throws_sequence_exhausted_when_at_999(): void
    {
        NumberSequence::create([
            'scope_key' => 'RKEF-PE',
            'discipline_code' => 'PE',
            'origin_code' => 'YTKC',
            'current_number' => 999,
        ]);

        $this->expectException(SequenceExhaustedException::class);

        $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '4400', 'YTKC');
    }

    // --- Number padding ---

    public function test_sequence_number_is_zero_padded_to_three_digits(): void
    {
        $result = $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '4400', 'YTKC');

        $this->assertMatchesRegularExpression('/\d{3}$/', $result);
        $this->assertStringEndsWith('001', $result);
    }

    // --- Scope key is project+discipline (shared across origins) ---

    public function test_scope_key_is_project_discipline_combination(): void
    {
        $result = $this->service->generateTechnicalNumber('RKEF', 'PE', 'DR', '4400', 'YTKC');

        // Verify the scope_key stored is "RKEF-PE"
        $sequence = NumberSequence::where('scope_key', 'RKEF-PE')->first();
        $this->assertNotNull($sequence);
        $this->assertSame(1, $sequence->current_number);
    }
}
