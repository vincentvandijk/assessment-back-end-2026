<?php

declare(strict_types=1);

namespace App\Shared\Presentation\Http\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class IndexController
{
    #[Route('/v1', name: 'index', methods: ['GET'], format: 'json')]
    public function __invoke(): JsonResponse
    {
        return new JsonResponse(['version' => 'v1']);
    }
}
