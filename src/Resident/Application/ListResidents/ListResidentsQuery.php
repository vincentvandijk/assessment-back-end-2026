<?php

declare(strict_types=1);

namespace App\Resident\Application\ListResidents;

use App\Shared\Application\Pagination;
use InvalidArgumentException;

final readonly class ListResidentsQuery
{
    /**
     * @throws InvalidArgumentException If a town ID is provided and is less than 1.
     */
    public function __construct(
        public ?int $townId,
        public Pagination $pagination,
    ) {
        if ($townId !== null && $townId < 1) {
            throw new InvalidArgumentException('Town ID must be a positive integer.');
        }
    }
}
