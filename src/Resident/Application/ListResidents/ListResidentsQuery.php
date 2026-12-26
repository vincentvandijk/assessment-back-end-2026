<?php

declare(strict_types=1);

namespace App\Resident\Application\ListResidents;

use App\Shared\Application\Pagination;

final readonly class ListResidentsQuery
{
    public function __construct(
        public ?string $municipalityId,
        public Pagination $pagination,
    ) {
    }
}
