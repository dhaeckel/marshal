<?php

declare(strict_types=1);

namespace Haeckel\Marshall;

#[\Attribute(\Attribute::TARGET_PARAMETER)]
final class SerializedName
{
    public function __construct(public readonly string $name)
    {
    }
}
