<?php

namespace App\Exceptions;

use Exception;

class DocumentNumberParsingException extends Exception
{
    private ?int $segmentPosition;
    private ?string $segmentName;

    public function __construct(
        string $message,
        ?int $segmentPosition = null,
        ?string $segmentName = null,
    ) {
        parent::__construct($message);
        $this->segmentPosition = $segmentPosition;
        $this->segmentName = $segmentName;
    }

    /**
     * Create an exception for invalid segment count.
     */
    public static function invalidSegmentCount(int $actual): self
    {
        return new self(
            message: "Document number must have exactly 4 or 6 segments, got {$actual}.",
        );
    }

    /**
     * Create an exception for an invalid segment value.
     */
    public static function invalidSegment(int $position, string $name, string $value): self
    {
        return new self(
            message: "Invalid {$name} at position {$position}: '{$value}'.",
            segmentPosition: $position,
            segmentName: $name,
        );
    }

    public function getSegmentPosition(): ?int
    {
        return $this->segmentPosition;
    }

    public function getSegmentName(): ?string
    {
        return $this->segmentName;
    }
}
