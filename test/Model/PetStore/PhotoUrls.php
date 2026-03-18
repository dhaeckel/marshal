<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Test\Model\PetStore;

use Haeckel\Marshall\Arr\Filter\KV;
use Haeckel\Marshall\Arr\Filter\Key;
use Haeckel\Marshall\Arr\Filter\FilterNull;
use Haeckel\Marshall\Arr\Filter\Value;
use Haeckel\Marshall\Json;

class PhotoUrls implements \Iterator, Json\BiMarshallableInterface
{
    use Json\MarshallableTrait;
    use Json\UnmarshallableTrait;

    private readonly array $urls;

    public function __construct(string ...$urls)
    {
        $this->urls = $urls;
    }

    public function current(): string
    {
        return \current($this->urls);
    }

    public function next(): void
    {
        \next($this->urls);
    }

    public function key(): ?int
    {
        return \key($this->urls);
    }

    public function valid(): bool
    {
        return \key($this->urls) !== null;
    }

    public function rewind(): void
    {
        \reset($this->urls);
    }

    public function getFilter(): FilterNull
    {
        return new FilterNull;
    }
}
