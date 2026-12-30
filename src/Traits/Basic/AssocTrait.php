<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\Basic;

use function count;
use function is_array;

trait AssocTrait
{
    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<mixed> $value
     */
    public static function isAssoc(mixed $value): bool
    {
        return is_array($value) && !array_is_list($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<mixed> $value
     */
    public static function isAssocLen(mixed $value): bool
    {
        return static::isAssoc($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{} $value
     */
    public static function isEmptyAssoc(mixed $value): bool
    {
        return false;
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{mixed} $value
     */
    public static function isAssocSolo(mixed $value): bool
    {
        return static::isAssoc($value) && (count($value) === 1);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{mixed, mixed} $value
     */
    public static function isAssocPair(mixed $value): bool
    {
        return static::isAssoc($value) && (count($value) === 2);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{mixed, mixed, mixed} $value
     */
    public static function isAssocTrio(mixed $value): bool
    {
        return static::isAssoc($value) && (count($value) === 3);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{mixed, mixed, mixed, mixed} $value
     */
    public static function isAssocQuad(mixed $value): bool
    {
        return static::isAssoc($value) && (count($value) === 4);
    }
}
