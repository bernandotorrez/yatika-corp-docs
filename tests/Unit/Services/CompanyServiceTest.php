<?php

use App\Exceptions\InvalidOriginCodeException;
use App\Exceptions\MaxSubsidiariesReachedException;
use App\Models\Company;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use App\Services\CompanyService;

uses(Tests\TestCase::class);
uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->repository = new \App\Repositories\CompanyRepository();
    $this->service = new CompanyService($this->repository);
});

describe('register', function () {
    it('registers a company with valid origin code', function () {
        $company = $this->service->register('YTKC', 'PT Yatika Corporindo');

        expect($company)->toBeInstanceOf(Company::class);
        expect($company->origin_code)->toBe('YTKC');
        expect($company->legal_name)->toBe('PT Yatika Corporindo');
        expect($company->status)->toBe('active');
    });

    it('accepts 2-letter origin codes', function () {
        $company = $this->service->register('AB', 'Test Company');

        expect($company->origin_code)->toBe('AB');
    });

    it('accepts 3-letter origin codes', function () {
        $company = $this->service->register('ABC', 'Test Company');

        expect($company->origin_code)->toBe('ABC');
    });

    it('accepts 4-letter origin codes', function () {
        $company = $this->service->register('ABCD', 'Test Company');

        expect($company->origin_code)->toBe('ABCD');
    });

    it('throws InvalidOriginCodeException for lowercase letters', function () {
        $this->service->register('ytkc', 'Test Company');
    })->throws(InvalidOriginCodeException::class);

    it('throws InvalidOriginCodeException for single character', function () {
        $this->service->register('A', 'Test Company');
    })->throws(InvalidOriginCodeException::class);

    it('throws InvalidOriginCodeException for 5+ characters', function () {
        $this->service->register('ABCDE', 'Test Company');
    })->throws(InvalidOriginCodeException::class);

    it('throws InvalidOriginCodeException for codes with numbers', function () {
        $this->service->register('AB1', 'Test Company');
    })->throws(InvalidOriginCodeException::class);

    it('throws InvalidOriginCodeException for empty string', function () {
        $this->service->register('', 'Test Company');
    })->throws(InvalidOriginCodeException::class);

    it('throws exception for duplicate origin code', function () {
        $this->service->register('YTKC', 'PT Yatika Corporindo');
        $this->service->register('YTKC', 'Another Company');
    })->throws(\InvalidArgumentException::class, "Origin code 'YTKC' is already registered.");

    it('throws MaxSubsidiariesReachedException when limit reached', function () {
        // Create 50 companies to fill the limit
        for ($i = 0; $i < 50; $i++) {
            $code = substr(str_pad(base_convert($i, 10, 26), 2, 'A', STR_PAD_LEFT), 0, 2);
            // Generate unique 2-4 letter codes
            $letters = range('A', 'Z');
            $first = $letters[intdiv($i, 26) % 26];
            $second = $letters[$i % 26];
            Company::create([
                'origin_code' => $first . $second,
                'legal_name' => "Company {$i}",
                'status' => 'active',
            ]);
        }

        $this->service->register('ZZZZ', 'One Too Many');
    })->throws(MaxSubsidiariesReachedException::class);
});

describe('deactivate', function () {
    it('deactivates an active company', function () {
        $company = $this->service->register('YTKC', 'PT Yatika Corporindo');

        $this->service->deactivate($company->id);

        $company->refresh();
        expect($company->status)->toBe('inactive');
    });
});

describe('isActive', function () {
    it('returns true for an active company', function () {
        $this->service->register('YTKC', 'PT Yatika Corporindo');

        expect($this->service->isActive('YTKC'))->toBeTrue();
    });

    it('returns false for a deactivated company', function () {
        $company = $this->service->register('YTKC', 'PT Yatika Corporindo');
        $this->service->deactivate($company->id);

        expect($this->service->isActive('YTKC'))->toBeFalse();
    });

    it('returns false for a non-existent origin code', function () {
        expect($this->service->isActive('XXXX'))->toBeFalse();
    });
});
