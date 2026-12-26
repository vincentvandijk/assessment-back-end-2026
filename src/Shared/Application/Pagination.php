<?php

declare(strict_types=1);

namespace App\Shared\Application;

use InvalidArgumentException;

final readonly class Pagination
{
    /**
     * @throws InvalidArgumentException If the page is not positive, the limit is outside 1–100, or the offset
     *                                  overflows.
     */
    public function __construct(public int $page, public int $limit)
    {
        if ($limit < 1 || $limit > 100) {
            throw new InvalidArgumentException('limit must be between 1 and 100.');
        }

        if ($page < 1 || $page - 1 > intdiv(PHP_INT_MAX, $limit)) {
            throw new InvalidArgumentException('Page must be a positive integer within the supported range.');
        }
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->limit;
    }
}
