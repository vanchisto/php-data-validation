<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\ArrRecOf;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait ArrRecTrioOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed} $value
     */
    public static function isArrRecTrioOf(mixed $value, callable $validator): bool
    {
        if (!static::isArrRecTrio($value)) {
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
     * @phpstan-assert-if-true array{non-empty-string: bool, non-empty-string: bool, non-empty-string: bool} $value
     */
    public static function isArrRecTrioOfBool(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isBool(...));
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: int, non-empty-string: int, non-empty-string: int} $value
     */
    public static function isArrRecTrioOfInt(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: non-negative-int, non-empty-string: non-negative-int, non-empty-string: non-negative-int} $value
     */
    public static function isArrRecTrioOfUInt(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isUInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: positive-int, non-empty-string: positive-int, non-empty-string: positive-int} $value
     */
    public static function isArrRecTrioOfPosInt(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isPosInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: negative-int, non-empty-string: negative-int, non-empty-string: negative-int} $value
     */
    public static function isArrRecTrioOfNegInt(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isNegInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: positive-int, non-empty-string: positive-int, non-empty-string: positive-int} $value
     */
    public static function isArrRecTrioOfIntId(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isIntId(...));
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: float, non-empty-string: float, non-empty-string: float} $value
     */
    public static function isArrRecTrioOfFloat(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: non-negative-float, non-empty-string: non-negative-float, non-empty-string: non-negative-float} $value
     */
    public static function isArrRecTrioOfUFloat(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isUFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: positive-float, non-empty-string: positive-float, non-empty-string: positive-float} $value
     */
    public static function isArrRecTrioOfPosFloat(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isPosFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: negative-float, non-empty-string: negative-float, non-empty-string: negative-float} $value
     */
    public static function isArrRecTrioOfNegFloat(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isNegFloat(...));
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: int|float, non-empty-string: int|float, non-empty-string: int|float} $value
     */
    public static function isArrRecTrioOfNum(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: non-negative-int|non-negative-float, non-empty-string: non-negative-int|non-negative-float, non-empty-string: non-negative-int|non-negative-float} $value
     */
    public static function isArrRecTrioOfUNum(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isUNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: positive-int|positive-float, non-empty-string: positive-int|positive-float, non-empty-string: positive-int|positive-float} $value
     */
    public static function isArrRecTrioOfPosNum(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isPosNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: negative-int|negative-float, non-empty-string: negative-int|negative-float, non-empty-string: negative-int|negative-float} $value
     */
    public static function isArrRecTrioOfNegNum(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isNegNum(...));
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: string, non-empty-string: string, non-empty-string: string} $value
     */
    public static function isArrRecTrioOfStr(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isStr(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: non-empty-string, non-empty-string: non-empty-string, non-empty-string: non-empty-string} $value
     */
    public static function isArrRecTrioOfStrLen(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isStrLen(...));
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: resource, non-empty-string: resource, non-empty-string: resource} $value
     */
    public static function isArrRecTrioOfRes(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isRes(...));
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: object, non-empty-string: object, non-empty-string: object} $value
     */
    public static function isArrRecTrioOfObj(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isObj(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: class-string, non-empty-string: class-string, non-empty-string: class-string} $value
     */
    public static function isArrRecTrioOfCls(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isCls(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: interface-string, non-empty-string: interface-string, non-empty-string: interface-string} $value
     */
    public static function isArrRecTrioOfIfc(mixed $value): bool
    {
        return static::isArrRecTrioOf($value, static::isIfc(...));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: TObject, non-empty-string: TObject, non-empty-string: TObject} $value
     */
    public static function isArrRecTrioOfObjOf(mixed $value, string $class): bool
    {
        return static::isArrRecTrioOf($value, static fn (mixed $v): bool => static::isObjOf($v, $class));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: class-string<TObject>, non-empty-string: class-string<TObject>, non-empty-string: class-string<TObject>} $value
     */
    public static function isArrRecTrioOfClsOf(mixed $value, string $class): bool
    {
        return static::isArrRecTrioOf($value, static fn (mixed $v): bool => static::isClsOf($v, $class));
    }
}
