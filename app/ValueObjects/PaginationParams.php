<?php

namespace App\ValueObjects;

/**
 * Value object encapsulating pagination parameters.
 */
class PaginationParams
{
    public readonly int $page;
    public readonly int $perPage;

    /**
     * Allowed per-page values.
     */
    public const ALLOWED_PER_PAGE = [10, 25, 50, 100];

    public function __construct(int $page = 1, int $perPage = 10)
    {
        $this->page = max(1, $page);
        $this->perPage = in_array($perPage, self::ALLOWED_PER_PAGE, true) ? $perPage : 10;
    }

    /**
     * Create PaginationParams from an array.
     *
     * @param array<string, mixed> $params
     * @return self
     */
    public static function fromArray(array $params): self
    {
        return new self(
            page: isset($params['page']) ? (int) $params['page'] : 1,
            perPage: isset($params['per_page']) ? (int) $params['per_page'] : 10,
        );
    }
}
