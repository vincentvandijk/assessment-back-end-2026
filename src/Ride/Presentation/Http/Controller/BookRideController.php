<?php

declare(strict_types=1);

namespace App\Ride\Presentation\Http\Controller;

use App\Ride\Application\BookRide\BookRideCommand;
use App\Ride\Application\BookRide\BookRideHandler;
use App\Ride\Application\RideView;
use App\Ride\Presentation\Http\Request\BookRideRequest;
use DomainException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\UuidV7;

final class BookRideController
{
    #[Route('/v1/rides', name: 'book_ride', methods: ['POST'], format: 'json')]
    public function __invoke(
        #[MapRequestPayload(acceptFormat: 'json', validationFailedStatusCode: 400)]
        BookRideRequest $request,
        BookRideHandler $handler,
    ): JsonResponse {
        $command = new BookRideCommand(UuidV7::fromString($request->residentId), $request->amount);

        try {
            $ride = $handler($command);
        } catch (DomainException $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 409);
        }

        return new JsonResponse(RideView::fromRide($ride), 201);
    }
}
