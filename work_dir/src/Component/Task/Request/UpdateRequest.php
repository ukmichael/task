<?php

declare(strict_types=1);

namespace App\Component\Task\Request;

use App\Component\Task\Status;
use Symfony\Component\Validator\Constraints as Assert;

readonly class UpdateRequest
{
    public function __construct(
        #[Assert\NotBlank(allowNull: true)]
        public ?string $title = null,
        public ?string $description = null,
        #[Assert\Choice(choices: [Status::New->value, Status::Done->value])]
        public ?string $status = null,
    ) {
    }
}
