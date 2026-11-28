<?php

declare(strict_types=1);

namespace JosefTraxler\LaravelMoney\Exceptions;

/**
 * Thrown when money cannot be allocated because of invalid input.
 */
class MoneyAllocationException extends \InvalidArgumentException implements MoneyException
{
    public static function negativeRatio(int $ratio): self
    {
        return new self(sprintf('Ratios must be zero or positive, %d given.', $ratio));
    }
}
