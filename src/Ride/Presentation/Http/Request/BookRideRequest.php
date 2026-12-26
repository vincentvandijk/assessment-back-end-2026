<?php

declare(strict_types=1);

namespace App\Ride\Presentation\Http\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class BookRideRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Uuid(versions: Assert\Uuid::V7_MONOTONIC)]
        public string $residentId,
        #[Assert\Positive]
        public int $amount,
    ) {
    }
}
