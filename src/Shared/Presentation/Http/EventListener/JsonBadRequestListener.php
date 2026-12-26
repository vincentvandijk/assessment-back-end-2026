<?php

declare(strict_types=1);

namespace App\Shared\Presentation\Http\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

#[AsEventListener]
final class JsonBadRequestListener
{
    public function __invoke(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();
        if (!$exception instanceof BadRequestHttpException || $event->getRequest()->getRequestFormat() !== 'json') {
            return;
        }

        $event->setResponse(new JsonResponse(['error' => $exception->getMessage()], 400));
    }
}
