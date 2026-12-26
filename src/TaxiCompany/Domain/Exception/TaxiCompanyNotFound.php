<?php

declare(strict_types=1);

namespace App\TaxiCompany\Domain\Exception;

use RuntimeException;
use Symfony\Component\Uid\UuidV7;

final class TaxiCompanyNotFound extends RuntimeException
{
    public function __construct(UuidV7 $id)
    {
        parent::__construct(sprintf('Taxi company with ID %s was not found.', $id));
    }
}
