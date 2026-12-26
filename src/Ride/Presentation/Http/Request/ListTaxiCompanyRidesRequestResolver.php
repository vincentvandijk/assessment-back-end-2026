<?php

declare(strict_types=1);

namespace App\Ride\Presentation\Http\Request;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\AsTargetedValueResolver;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

#[AsTargetedValueResolver]
final class ListTaxiCompanyRidesRequestResolver implements ValueResolverInterface
{
    /** @return iterable<ListTaxiCompanyRidesRequest> */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        return [
            new ListTaxiCompanyRidesRequest($request->attributes->getString('taxiCompanyId')),
        ];
    }
}
