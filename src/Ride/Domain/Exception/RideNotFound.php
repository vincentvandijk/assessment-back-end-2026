<?php

declare(strict_types=1);

namespace App\Ride\Domain\Exception;

use RuntimeException;
use Symfony\Component\Uid\UuidV7;

final class RideNotFound extends RuntimeException
{
    public function __construct(UuidV7 $id)
    {
        parent::__construct(sprintf('Ride with ID %s was not found.', $id));
    }
}
