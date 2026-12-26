<?php

declare(strict_types=1);

namespace App\Ride\Presentation\Http\Request;

use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Uid\UuidV7;

final readonly class ListTaxiCompanyRidesRequest
{
    public UuidV7 $taxiCompanyId;

    public function __construct(string $taxiCompanyId)
    {
        if (!UuidV7::isValid($taxiCompanyId)) {
            throw new BadRequestHttpException('Taxi company ID must be a UUID v7.');
        }

        $this->taxiCompanyId = UuidV7::fromString($taxiCompanyId);
    }
}
