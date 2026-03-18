<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Json;

use Haeckel\Marshall\{Arr, UnmarshalEx};

trait UnmarshallableTrait
{
    use Arr\UnmarshallableTrait;

    /**
     * @throws \JsonException
     * @throws UnmarshalEx
     */
    public static function unmarshallFromJson(string $json): static
    {
        $data = \json_decode($json, true, flags: \JSON_THROW_ON_ERROR);
        return self::unmarshallFromArray($data);
    }
}
