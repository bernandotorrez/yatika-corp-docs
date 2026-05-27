<?php

use App\Services\AIClassificationService;
use App\ValueObjects\ClassificationSuggestion;
use App\ValueObjects\MetadataExtraction;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;

uses(Tests\TestCase::class);

function createMockClient(array $responses): Client
{
    $mock = new MockHandler($responses);
    $handlerStack = HandlerStack::create($mock);

    return new Client(['handler' => $handlerStack]);
}

function createAIResponse(string $content): Response
{
    $body = json_encode([
        'choices' => [
            [
                'message' => [
                    'content' => $content,
                ],
            ],
        ],
    ]);

    return new Response(200, ['Content-Type' => 'application/json'], $body);
}

describe('classify', function () {
    it('returns valid classification when AI returns valid codes', function () {
        $aiContent = json_encode([
            'discipline_code' => 'GE',
            'document_type_code' => 'DE',
        ]);

        $client = createMockClient([createAIResponse($aiContent)]);
        $service = new AIClassificationService($client);

        $result = $service->classify('Some document content about general design');

        expect($result['discipline_code'])->toBe('GE');
        expect($result['document_type_code'])->toBe('DE');
        expect($result['is_valid'])->toBeTrue();
    });

    it('discards suggestion when discipline code is invalid', function () {
        $aiContent = json_encode([
            'discipline_code' => 'XX',
            'document_type_code' => 'DE',
        ]);

        $client = createMockClient([createAIResponse($aiContent)]);
        $service = new AIClassificationService($client);

        $result = $service->classify('Some content');

        expect($result['discipline_code'])->toBeNull();
        expect($result['document_type_code'])->toBeNull();
        expect($result['is_valid'])->toBeFalse();
    });

    it('discards suggestion when document type code is invalid', function () {
        $aiContent = json_encode([
            'discipline_code' => 'GE',
            'document_type_code' => 'ZZ',
        ]);

        $client = createMockClient([createAIResponse($aiContent)]);
        $service = new AIClassificationService($client);

        $result = $service->classify('Some content');

        expect($result['discipline_code'])->toBeNull();
        expect($result['document_type_code'])->toBeNull();
        expect($result['is_valid'])->toBeFalse();
    });

    it('handles connection timeout gracefully', function () {
        $mock = new MockHandler([
            new ConnectException(
                'Connection timed out',
                new Request('POST', '/v1/chat/completions')
            ),
        ]);
        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $service = new AIClassificationService($client);
        $result = $service->classify('Some content');

        expect($result['discipline_code'])->toBeNull();
        expect($result['document_type_code'])->toBeNull();
        expect($result['is_valid'])->toBeFalse();
    });

    it('handles server error gracefully', function () {
        $client = createMockClient([new Response(500, [], 'Internal Server Error')]);
        $service = new AIClassificationService($client);

        $result = $service->classify('Some content');

        expect($result['is_valid'])->toBeFalse();
    });

    it('handles malformed JSON response gracefully', function () {
        $response = new Response(200, ['Content-Type' => 'application/json'], 'not json');
        $client = createMockClient([$response]);
        $service = new AIClassificationService($client);

        $result = $service->classify('Some content');

        expect($result['is_valid'])->toBeFalse();
    });

    it('handles empty AI content gracefully', function () {
        $body = json_encode(['choices' => [['message' => ['content' => '']]]]);
        $response = new Response(200, ['Content-Type' => 'application/json'], $body);
        $client = createMockClient([$response]);
        $service = new AIClassificationService($client);

        $result = $service->classify('Some content');

        expect($result['is_valid'])->toBeFalse();
    });

    it('validates all 18 discipline codes as valid', function () {
        $validCodes = ['AP', 'AU', 'CD', 'CS', 'EL', 'EN', 'GE', 'GM', 'HS', 'IC', 'ME', 'NC', 'PE', 'PL', 'PM', 'QA', 'TD', 'VD'];

        foreach ($validCodes as $code) {
            $aiContent = json_encode([
                'discipline_code' => $code,
                'document_type_code' => 'DE',
            ]);

            $client = createMockClient([createAIResponse($aiContent)]);
            $service = new AIClassificationService($client);

            $result = $service->classify('Content');
            expect($result['is_valid'])->toBeTrue("Expected discipline code {$code} to be valid");
            expect($result['discipline_code'])->toBe($code);
        }
    });

    it('normalizes lowercase codes to uppercase', function () {
        $aiContent = json_encode([
            'discipline_code' => 'ge',
            'document_type_code' => 'de',
        ]);

        $client = createMockClient([createAIResponse($aiContent)]);
        $service = new AIClassificationService($client);

        $result = $service->classify('Some content');

        expect($result['discipline_code'])->toBe('GE');
        expect($result['document_type_code'])->toBe('DE');
        expect($result['is_valid'])->toBeTrue();
    });
});

describe('extractMetadata', function () {
    it('extracts title, author, and date when present', function () {
        $aiContent = json_encode([
            'title' => 'Equipment Specification Report',
            'author' => 'John Smith',
            'date' => '2024-03-15',
        ]);

        $client = createMockClient([createAIResponse($aiContent)]);
        $service = new AIClassificationService($client);

        $result = $service->extractMetadata('Document content with title and author');

        expect($result['title'])->toBe('Equipment Specification Report');
        expect($result['author'])->toBe('John Smith');
        expect($result['date'])->toBe('2024-03-15');
    });

    it('returns null fields when metadata not found', function () {
        $aiContent = json_encode([
            'title' => null,
            'author' => null,
            'date' => null,
        ]);

        $client = createMockClient([createAIResponse($aiContent)]);
        $service = new AIClassificationService($client);

        $result = $service->extractMetadata('Unstructured content');

        expect($result['title'])->toBeNull();
        expect($result['author'])->toBeNull();
        expect($result['date'])->toBeNull();
    });

    it('handles connection timeout gracefully', function () {
        $mock = new MockHandler([
            new ConnectException(
                'Connection timed out',
                new Request('POST', '/v1/chat/completions')
            ),
        ]);
        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $service = new AIClassificationService($client);
        $result = $service->extractMetadata('Some content');

        expect($result['title'])->toBeNull();
        expect($result['author'])->toBeNull();
        expect($result['date'])->toBeNull();
    });

    it('handles server error gracefully', function () {
        $client = createMockClient([new Response(500, [], 'Internal Server Error')]);
        $service = new AIClassificationService($client);

        $result = $service->extractMetadata('Some content');

        expect($result['title'])->toBeNull();
        expect($result['author'])->toBeNull();
        expect($result['date'])->toBeNull();
    });

    it('discards empty string metadata values', function () {
        $aiContent = json_encode([
            'title' => '',
            'author' => '  ',
            'date' => '2024-01-01',
        ]);

        $client = createMockClient([createAIResponse($aiContent)]);
        $service = new AIClassificationService($client);

        $result = $service->extractMetadata('Content');

        expect($result['title'])->toBeNull();
        expect($result['author'])->toBeNull();
        expect($result['date'])->toBe('2024-01-01');
    });
});
