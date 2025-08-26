<?php

declare(strict_types=1);

namespace App\Component\Task;

enum Status: string
{
    case New = 'new';
    case Done = 'done';
}
