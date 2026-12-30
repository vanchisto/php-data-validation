<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\AssocOf;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait AssocPairOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @return bool
     * @phpstan-assert-if-true array{mixed, mixed} $value
     */
    public static function isAssocPairOf(mixed $value, callable $validator): bool
    {
        if (!static::isAssocPair($value)) {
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
     * @phpstan-assert-if-true array{bool, bool} $value
     */
    public static function isAssocPairOfBool(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isBool(...));
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{int, int} $value
     */
    public static function isAssocPairOfInt(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-int, non-negative-int} $value
     */
    public static function isAssocPairOfUInt(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isUInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int, positive-int} $value
     */
    public static function isAssocPairOfPosInt(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isPosInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-int, negative-int} $value
     */
    public static function isAssocPairOfNegInt(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isNegInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int, positive-int} $value
     */
    public static function isAssocPairOfIntId(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isIntId(...));
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{float, float} $value
     */
    public static function isAssocPairOfFloat(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-float, non-negative-float} $value
     */
    public static function isAssocPairOfUFloat(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isUFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-float, positive-float} $value
     */
    public static function isAssocPairOfPosFloat(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isPosFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-float, negative-float} $value
     */
    public static function isAssocPairOfNegFloat(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isNegFloat(...));
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{int|float, int|float} $value
     */
    public static function isAssocPairOfNum(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function isAssocPairOfUNum(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isUNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function isAssocPairOfPosNum(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isPosNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function isAssocPairOfNegNum(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isNegNum(...));
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{string, string} $value
     */
    public static function isAssocPairOfStr(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isStr(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string, non-empty-string} $value
     */
    public static function isAssocPairOfStrLen(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isStrLen(...));
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{resource, resource} $value
     */
    public static function isAssocPairOfRes(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isRes(...));
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{object, object} $value
     */
    public static function isAssocPairOfObj(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isObj(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{class-string, class-string} $value
     */
    public static function isAssocPairOfCls(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isCls(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{interface-string, interface-string} $value
     */
    public static function isAssocPairOfIfc(mixed $value): bool
    {
        return static::isAssocPairOf($value, static::isIfc(...));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{TObject, TObject} $value
     */
    public static function isAssocPairOfObjOf(mixed $value, string $class): bool
    {
        return static::isAssocPairOf($value, static fn (mixed $v): bool => static::isObjOf($v, $class));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{class-string<TObject>, class-string<TObject>} $value
     */
    public static function isAssocPairOfClsOf(mixed $value, string $class): bool
    {
        return static::isAssocPairOf($value, static fn (mixed $v): bool => static::isClsOf($v, $class));
    }
}
