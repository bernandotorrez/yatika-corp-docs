<?php

namespace App\ValueObjects;

class DocumentNumber
{
    public const CATEGORY_GENERAL = 'general';
    public const CATEGORY_TECHNICAL = 'technical';

    public readonly string $category;
    public readonly ?string $project;
    public readonly string $discipline;
    public readonly string $type;
    public readonly ?string $systemArea;
    public readonly string $origin;
    public readonly string $number;

    private function __construct(
        string $category,
        ?string $project,
        string $discipline,
        string $type,
        ?string $systemArea,
        string $origin,
        string $number,
    ) {
        $this->category = $category;
        $this->project = $project;
        $this->discipline = $discipline;
        $this->type = $type;
        $this->systemArea = $systemArea;
        $this->origin = $origin;
        $this->number = $number;
    }

    /**
     * Create a general document number (4-segment: Discipline-Type-Origin-Number).
     */
    public static function general(
        string $discipline,
        string $type,
        string $origin,
        string $number,
    ): self {
        return new self(
            category: self::CATEGORY_GENERAL,
            project: null,
            discipline: $discipline,
            type: $type,
            systemArea: null,
            origin: $origin,
            number: $number,
        );
    }

    /**
     * Create a technical document number (6-segment: Project-Discipline-Type-System/Area-Origin-Number).
     */
    public static function technical(
        string $project,
        string $discipline,
        string $type,
        string $systemArea,
        string $origin,
        string $number,
    ): self {
        return new self(
            category: self::CATEGORY_TECHNICAL,
            project: $project,
            discipline: $discipline,
            type: $type,
            systemArea: $systemArea,
            origin: $origin,
            number: $number,
        );
    }

    /**
     * Get the segments in order as an array.
     */
    public function segments(): array
    {
        if ($this->category === self::CATEGORY_GENERAL) {
            return [$this->discipline, $this->type, $this->origin, $this->number];
        }

        return [$this->project, $this->discipline, $this->type, $this->systemArea, $this->origin, $this->number];
    }
}
