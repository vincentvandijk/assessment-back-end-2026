<?php

declare(strict_types=1);

namespace App\Resident\Presentation\Http\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class ListResidentsRequest
{
    public function __construct(
        #[Assert\NotBlank(allowNull: true)]
        #[Assert\Uuid(versions: Assert\Uuid::V7_MONOTONIC)]
        public ?string $municipalityId = null,
        #[Assert\Positive]
        public int $page = 1,
        #[Assert\Range(min: 1, max: 100)]
        public int $limit = 25,
    ) {
    }
}
