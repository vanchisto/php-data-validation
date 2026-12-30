<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\AssocOf;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait AssocLenOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @return bool
     * @phpstan-assert-if-true associative-array<mixed> $value
     */
    public static function isAssocLenOf(mixed $value, callable $validator): bool
    {
        if (!static::isAssocLen($value)) {
            return false;
        }
        foreach ($value as $itemValue) {
            if (!$validator($itemValue)) {
                return false;
            }
        }
        return true;
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<bool> $value
     */
    public static function isAssocLenOfBool(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isBool(...));
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<int> $value
     */
    public static function isAssocLenOfInt(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<non-negative-int> $value
     */
    public static function isAssocLenOfUInt(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isUInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<positive-int> $value
     */
    public static function isAssocLenOfPosInt(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isPosInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<negative-int> $value
     */
    public static function isAssocLenOfNegInt(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isNegInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<positive-int> $value
     */
    public static function isAssocLenOfIntId(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isIntId(...));
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<float> $value
     */
    public static function isAssocLenOfFloat(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<non-negative-float> $value
     */
    public static function isAssocLenOfUFloat(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isUFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<positive-float> $value
     */
    public static function isAssocLenOfPosFloat(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isPosFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<negative-float> $value
     */
    public static function isAssocLenOfNegFloat(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isNegFloat(...));
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<int|float> $value
     */
    public static function isAssocLenOfNum(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<non-negative-int|non-negative-float> $value
     */
    public static function isAssocLenOfUNum(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isUNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<positive-int|positive-float> $value
     */
    public static function isAssocLenOfPosNum(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isPosNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<negative-int|negative-float> $value
     */
    public static function isAssocLenOfNegNum(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isNegNum(...));
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<string> $value
     */
    public static function isAssocLenOfStr(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isStr(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<non-empty-string> $value
     */
    public static function isAssocLenOfStrLen(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isStrLen(...));
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<resource> $value
     */
    public static function isAssocLenOfRes(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isRes(...));
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<object> $value
     */
    public static function isAssocLenOfObj(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isObj(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<class-string> $value
     */
    public static function isAssocLenOfCls(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isCls(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true associative-array<interface-string> $value
     */
    public static function isAssocLenOfIfc(mixed $value): bool
    {
        return static::isAssocLenOf($value, static::isIfc(...));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true associative-array<TObject> $value
     */
    public static function isAssocLenOfObjOf(mixed $value, string $class): bool
    {
        return static::isAssocLenOf($value, static fn (mixed $v): bool => static::isObjOf($v, $class));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true associative-array<class-string<TObject>> $value
     */
    public static function isAssocLenOfClsOf(mixed $value, string $class): bool
    {
        return static::isAssocLenOf($value, static fn (mixed $v): bool => static::isClsOf($v, $class));
    }
}
