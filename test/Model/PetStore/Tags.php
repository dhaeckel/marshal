<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Test\Model\PetStore;

use Haeckel\Marshall\Json;

class Tags implements \Iterator, Json\BiMarshallableInterface
{
    use Json\MarshallableTrait;
    use Json\UnmarshallableTrait;

    private readonly array $container;

    public function __construct(Tag ...$tags) 
    {
        $this->container = $tags;
    }

    public function current(): Tag
    {
        return \current($this->container);
    }

    public function next(): void
    {
        \next($this->container);
    }

    public function key(): ?int
    {
        return \key($this->container);
    }

    public function valid(): bool
    {
        return \key($this->container) !== null;
    }

    public function rewind(): void
    {
        \reset($this->container);
    }
}
