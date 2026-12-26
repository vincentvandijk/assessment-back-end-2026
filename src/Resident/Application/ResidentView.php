<?php

declare(strict_types=1);

namespace App\Resident\Application;

final readonly class ResidentView
{
    public function __construct(
        public string $id,
        public string $municipalityId,
        public string $address,
    ) {
    }
}
