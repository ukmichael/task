<?php

declare(strict_types=1);

namespace App\Component\Task\Request;

use Symfony\Component\Validator\Constraints as Assert;

readonly class ListRequest
{
    public function __construct(
        public int $from = 0,
        public ?int $limit = 100,
        #[Assert\Choice(options: ['id', 'createdAt'], message: 'Разрешенные значения: id, createdAt')]
        public ?string $sortBy = 'createdAt',
        #[Assert\Choice(options: ['ASC', 'DESC'], message: 'Разрешенные значения: ASC, DESC')]
        public ?string $sortOrder = 'DESC',
    ) {
    }
}
