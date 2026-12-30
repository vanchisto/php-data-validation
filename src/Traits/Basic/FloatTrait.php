<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\Basic;

use function is_float;

trait FloatTrait
{
    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true float $value
     */
    public static function isFloat(mixed $value): bool
    {
        return is_float($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-negative-float $value
     */
    public static function isUFloat(mixed $value): bool
    {
        return static::isFloat($value) && ($value >= 0.0);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true positive-float $value
     */
    public static function isPosFloat(mixed $value): bool
    {
        return static::isFloat($value) && ($value > 0.0);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true negative-float $value
     */
    public static function isNegFloat(mixed $value): bool
    {
        return static::isFloat($value) && ($value < 0.0);
    }
}
