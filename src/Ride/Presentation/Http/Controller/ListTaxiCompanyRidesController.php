<?php

declare(strict_types=1);

namespace App\Ride\Presentation\Http\Controller;

use App\Ride\Application\ListTaxiCompanyRides\ListTaxiCompanyRidesHandler;
use App\Ride\Application\ListTaxiCompanyRides\ListTaxiCompanyRidesQuery;
use App\Ride\Presentation\Http\Request\ListTaxiCompanyRidesRequest;
use App\Ride\Presentation\Http\Request\ListTaxiCompanyRidesRequestResolver;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\ValueResolver;
use Symfony\Component\Routing\Attribute\Route;

final class ListTaxiCompanyRidesController
{
    #[Route('/v1/taxi-companies/{taxiCompanyId}/rides', name: 'list_taxi_company_rides', methods: ['GET'], format: 'json')]
    public function __invoke(
        #[ValueResolver(ListTaxiCompanyRidesRequestResolver::class)]
        ListTaxiCompanyRidesRequest $request,
        ListTaxiCompanyRidesHandler $handler,
    ): JsonResponse {
        $rides = $handler(new ListTaxiCompanyRidesQuery($request->taxiCompanyId));
        if ($rides === null) {
            return new JsonResponse(['error' => 'The taxi company does not exist.'], 404);
        }

        return new JsonResponse($rides);
    }
}
