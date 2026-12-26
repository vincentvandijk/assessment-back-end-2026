<?php

declare(strict_types=1);

namespace App\Resident\Domain\Exception;

use RuntimeException;
use Symfony\Component\Uid\UuidV7;

final class ResidentNotFound extends RuntimeException
{
    public function __construct(UuidV7 $id)
    {
        parent::__construct(sprintf('Resident with ID %s was not found.', $id));
    }
}
