<?php

declare(strict_types=1);

namespace App\Core\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_PARAMETER)]
readonly class CustomRequestPayloadAttribute
{
    /**
     * @param array<string> $serializeGroups
     * @param array<string> $validationGroups
     */
    public function __construct(
        private array $serializeGroups = [],
        private array $validationGroups = [],
        private ?bool $json = true,
    ) {
    }

    /**
     * @return array<string>
     */
    public function getValidationGroups(): array
    {
        return $this->validationGroups;
    }

    /**
     * @return array<string>
     */
    public function getSerializeGroups(): array
    {
        return $this->serializeGroups;
    }

    public function isJson(): ?bool
    {
        return $this->json;
    }
}
