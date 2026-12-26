<?php

declare(strict_types=1);

namespace App\Resident\Presentation\Http\Controller;

use App\Resident\Application\ListResidents\ListResidentsHandler;
use App\Resident\Application\ListResidents\ListResidentsQuery;
use App\Shared\Application\Pagination;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class ListResidentsController
{
    #[Route('/v1/residents', name: 'list_residents', methods: ['GET'], format: 'json')]
    public function __invoke(
        ListResidentsHandler $handler,
        #[MapQueryParameter(validationFailedStatusCode: 400)]
        ?int $townId = null,
        #[MapQueryParameter(validationFailedStatusCode: 400)]
        int $page = 1,
        #[MapQueryParameter(validationFailedStatusCode: 400)]
        int $limit = 25,
    ): JsonResponse {
        try {
            $query = new ListResidentsQuery($townId, new Pagination($page, $limit));
        } catch (InvalidArgumentException $exception) {
            throw new BadRequestHttpException($exception->getMessage(), $exception);
        }

        return new JsonResponse($handler($query));
    }
}
