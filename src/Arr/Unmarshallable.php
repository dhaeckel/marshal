<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Arr;

interface Unmarshallable
{
    /** @var array<string,mixed> */
    public static function unmarshallFromArray(array $data): static;
}
