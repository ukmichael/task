<?php

declare(strict_types=1);

namespace App\Core\Exception;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Throwable;

class ValidationException extends HttpException
{
    public function __construct(ConstraintViolationListInterface $validationErrors, int $code = 0, ?Throwable $previous = null)
    {
        $message = $this->buildErrorMessageFromConstraintViolations($validationErrors);

        parent::__construct(Response::HTTP_BAD_REQUEST, $message, $previous, [], $code);
    }

    private function buildErrorMessageFromConstraintViolations(ConstraintViolationListInterface $validationErrors): string
    {
        $errorTexts = [];

        foreach ($validationErrors as $validationError) {
            if ($validationError instanceof ConstraintViolation) {
                $errorTexts[] = $validationError->getPropertyPath().': '.$validationError->getMessage();
            }
        }

        return implode(', ', $errorTexts);
    }
}
