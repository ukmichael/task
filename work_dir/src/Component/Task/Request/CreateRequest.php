<?php

declare(strict_types=1);

namespace App\Component\Task\Request;

use Symfony\Component\Validator\Constraints as Assert;

readonly class CreateRequest
{
    public function __construct(
        #[Assert\NotBlank]
        public ?string $title = null,
        public ?string $description = null,
    ) {
    }
}
