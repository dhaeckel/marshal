<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Json;

use Haeckel\Marshall\Arr\Marshallable;
use Haeckel\Marshall\Arr\Unmarshallable;

interface BiMarshallableInterface extends \JsonSerializable, Marshallable, Unmarshallable
{
    public static function unmarshallFromJson(string $json): static;
}
