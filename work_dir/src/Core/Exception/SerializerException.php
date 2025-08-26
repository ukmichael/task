<?php

declare(strict_types=1);

namespace App\Core\Exception;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class SerializerException extends HttpException
{
    public function __construct(Throwable $throwable, int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct(Response::HTTP_BAD_REQUEST, $throwable->getMessage(), $previous, [], $code);
    }
}
