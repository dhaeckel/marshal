<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Arr;

trait MarshallableTrait
{
    /**
     * @param null|Filter\KV|Filter\Key|Filter\Value $filter
     * when null is passed, no filter is applied.
     * Use {@see \Haeckel\Marshall\Arr\Filter\EmptyFilter} to emulate the default filter
     */
    public function marshallToArray(
        null|Filter\KV|Filter\Key|Filter\Value $filter = null,
    ): array {
        $vars = \get_object_vars($this);
        if ($filter !== null) {
            $mode = match (true) {
                $filter instanceof Filter\KV => \ARRAY_FILTER_USE_BOTH,
                $filter instanceof Filter\Key => \ARRAY_FILTER_USE_KEY,
                default => 0,
            };
            $vars = \array_filter($vars, $filter, $mode);
        }

        foreach ($vars as $key => $val) {
            if ($val instanceof Marshallable) {
                $vars[$key] = $val->marshallToArray($filter);
            }
            if ($val instanceof \stdClass) {
                $vars[$key] = (array) $val;
            }
        }

        return $vars;
    }
}
