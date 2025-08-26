<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use App\Core\Exception\ValidationException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Validator\Exception\ValidationFailedException;

readonly class ExceptionSubscriber implements EventSubscriberInterface
{
    public function processException(ExceptionEvent $event): void
    {
        $throwable = $event->getThrowable();
        $payload = ['message' => 'Внутренняя ошибка'];

        if ($throwable instanceof HttpException && !str_starts_with((string) $throwable->getStatusCode(), '5')) {
            $payload['message'] = $throwable->getMessage();
        }

        if ($throwable instanceof HttpException && $throwable->getPrevious() instanceof ValidationFailedException) {
            $validationException = new ValidationException($throwable->getPrevious()->getViolations());
            $payload['message'] = $validationException->getMessage();
        }

        $event->setResponse(new JsonResponse($payload));
    }

    /**
     * @return array<string, array<array<string|int>>>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => [
                ['processException', 0],
            ],
        ];
    }
}
