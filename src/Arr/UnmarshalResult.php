<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Arr;

class UnmarshalResult
{
    public function __construct(
        public readonly mixed $data,
        public readonly bool $ok = true,
        public readonly string $error = '',
    ) {
    }
}
