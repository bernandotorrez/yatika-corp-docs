<?php

namespace Tests\Unit\Services;

use App\Exceptions\InvalidCodeException;
use App\Exceptions\SequenceExhaustedException;
use App\Models\Company;
use App\Models\NumberSequence;
use App\Services\NumberGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NumberGeneratorServiceTest extends TestCase
{
    use RefreshDatabase;

    private NumberGeneratorService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(NumberGeneratorService::class);

        // Create an active company for origin validation
        Company::create([
            'origin_code' => 'YTKC',
            'legal_name' => 'Yatika Corp',
            'status' => 'active',
        ]);
    }

    public function test_generates_general_number_with_correct_format(): void
    {
        $result = $this->service->generateGeneralNumber('GE', 'DE', 'YTKC');

        $this->assertSame('GE-DE-YTKC-001', $result);
    }

    public function test_generates_sequential_numbers(): void
    {
        $first = $this->service->generateGeneralNumber('GE', 'DE', 'YTKC');
        $second = $this->service->generateGeneralNumber('GE', 'BR', 'YTKC');

        $this->assertSame('GE-DE-YTKC-001', $first);
        $this->assertSame('GE-BR-YTKC-002', $second);
    }

    public function test_different_disciplines_have_separate_sequences(): void
    {
        $first = $this->service->generateGeneralNumber('GE', 'DE', 'YTKC');
        $second = $this->service->generateGeneralNumber('EL', 'DE', 'YTKC');

        $this->assertSame('GE-DE-YTKC-001', $first);
        $this->assertSame('EL-DE-YTKC-001', $second);
    }

    public function test_throws_invalid_code_exception_for_invalid_discipline(): void
    {
        $this->expectException(InvalidCodeException::class);

        $this->service->generateGeneralNumber('XX', 'DE', 'YTKC');
    }

    public function test_throws_invalid_code_exception_for_invalid_document_type(): void
    {
        $this->expectException(InvalidCodeException::class);

        $this->service->generateGeneralNumber('GE', 'ZZ', 'YTKC');
    }

    public function test_throws_invalid_code_exception_for_inactive_origin(): void
    {
        Company::create([
            'origin_code' => 'DEAD',
            'legal_name' => 'Inactive Corp',
            'status' => 'inactive',
        ]);

        $this->expectException(InvalidCodeException::class);

        $this->service->generateGeneralNumber('GE', 'DE', 'DEAD');
    }

    public function test_throws_invalid_code_exception_for_unknown_origin(): void
    {
        $this->expectException(InvalidCodeException::class);

        $this->service->generateGeneralNumber('GE', 'DE', 'NOPE');
    }

    public function test_throws_sequence_exhausted_exception_at_999(): void
    {
        // Pre-seed the sequence at 999
        NumberSequence::create([
            'scope_key' => 'GE-YTKC',
            'discipline_code' => 'GE',
            'origin_code' => 'YTKC',
            'current_number' => 999,
        ]);

        $this->expectException(SequenceExhaustedException::class);

        $this->service->generateGeneralNumber('GE', 'DE', 'YTKC');
    }

    public function test_numbers_are_zero_padded_to_three_digits(): void
    {
        $result = $this->service->generateGeneralNumber('GE', 'DE', 'YTKC');

        $this->assertMatchesRegularExpression('/^\w{2}-\w{2}-\w{4}-\d{3}$/', $result);
    }

    public function test_normalizes_input_to_uppercase(): void
    {
        $result = $this->service->generateGeneralNumber('ge', 'de', 'ytkc');

        $this->assertSame('GE-DE-YTKC-001', $result);
    }
}
