<?php

declare(strict_types=1);

namespace App\Geography\Domain\Exception;

use RuntimeException;
use Symfony\Component\Uid\UuidV7;

final class AddressNotFound extends RuntimeException
{
    public function __construct(UuidV7 $id)
    {
        parent::__construct(sprintf('Address with ID %s was not found.', $id));
    }
}
