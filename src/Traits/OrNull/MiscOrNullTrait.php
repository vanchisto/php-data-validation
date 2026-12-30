<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\OrNull;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait MiscOrNullTrait
{
    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true resource|null $value
     */
    public static function isResOrNull(mixed $value): bool
    {
        return static::isNull($value) || static::isRes($value);
    }
}
