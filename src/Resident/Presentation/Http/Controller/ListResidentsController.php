<?php

declare(strict_types=1);

namespace App\Resident\Presentation\Http\Controller;

use App\Resident\Application\ListResidents\ListResidentsHandler;
use App\Resident\Application\ListResidents\ListResidentsQuery;
use App\Resident\Presentation\Http\Request\ListResidentsRequest;
use App\Shared\Application\Pagination;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class ListResidentsController
{
    #[Route('/v1/residents', name: 'list_residents', methods: ['GET'], format: 'json')]
    public function __invoke(
        #[MapQueryString(validationFailedStatusCode: 400)]
        ListResidentsRequest $request,
        ListResidentsHandler $handler,
    ): JsonResponse {
        try {
            $pagination = new Pagination($request->page, $request->limit);
        } catch (InvalidArgumentException $exception) {
            throw new BadRequestHttpException($exception->getMessage(), $exception);
        }

        return new JsonResponse($handler(new ListResidentsQuery($request->municipalityId, $pagination)));
    }
}
