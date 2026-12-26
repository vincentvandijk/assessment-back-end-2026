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
use Symfony\Component\Uid\UuidV7;

final class ListResidentsController
{
    #[Route('/v1/residents', name: 'list_residents', methods: ['GET'], format: 'json')]
    public function __invoke(
        ListResidentsHandler $handler,
        #[MapQueryParameter(validationFailedStatusCode: 400)]
        ?string $municipalityId = null,
        #[MapQueryParameter(validationFailedStatusCode: 400)]
        int $page = 1,
        #[MapQueryParameter(validationFailedStatusCode: 400)]
        int $limit = 25,
    ): JsonResponse {
        if ($municipalityId !== null && !UuidV7::isValid($municipalityId)) {
            throw new BadRequestHttpException('Municipality ID must be a UUID v7.');
        }

        try {
            $query = new ListResidentsQuery($municipalityId, new Pagination($page, $limit));
        } catch (InvalidArgumentException $exception) {
            throw new BadRequestHttpException($exception->getMessage(), $exception);
        }

        return new JsonResponse($handler($query));
    }
}
