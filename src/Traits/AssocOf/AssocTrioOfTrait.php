<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\AssocOf;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait AssocTrioOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @return bool
     * @phpstan-assert-if-true array{mixed, mixed, mixed} $value
     */
    public static function isAssocTrioOf(mixed $value, callable $validator): bool
    {
        if (!static::isAssocTrio($value)) {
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
     * @phpstan-assert-if-true array{bool, bool, bool} $value
     */
    public static function isAssocTrioOfBool(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isBool(...));
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{int, int, int} $value
     */
    public static function isAssocTrioOfInt(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-int, non-negative-int, non-negative-int} $value
     */
    public static function isAssocTrioOfUInt(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isUInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int, positive-int, positive-int} $value
     */
    public static function isAssocTrioOfPosInt(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isPosInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-int, negative-int, negative-int} $value
     */
    public static function isAssocTrioOfNegInt(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isNegInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int, positive-int, positive-int} $value
     */
    public static function isAssocTrioOfIntId(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isIntId(...));
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{float, float, float} $value
     */
    public static function isAssocTrioOfFloat(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-float, non-negative-float, non-negative-float} $value
     */
    public static function isAssocTrioOfUFloat(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isUFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-float, positive-float, positive-float} $value
     */
    public static function isAssocTrioOfPosFloat(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isPosFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-float, negative-float, negative-float} $value
     */
    public static function isAssocTrioOfNegFloat(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isNegFloat(...));
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{int|float, int|float, int|float} $value
     */
    public static function isAssocTrioOfNum(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-int|non-negative-float, non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function isAssocTrioOfUNum(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isUNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int|positive-float, positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function isAssocTrioOfPosNum(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isPosNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-int|negative-float, negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function isAssocTrioOfNegNum(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isNegNum(...));
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{string, string, string} $value
     */
    public static function isAssocTrioOfStr(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isStr(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string, non-empty-string, non-empty-string} $value
     */
    public static function isAssocTrioOfStrLen(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isStrLen(...));
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{resource, resource, resource} $value
     */
    public static function isAssocTrioOfRes(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isRes(...));
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{object, object, object} $value
     */
    public static function isAssocTrioOfObj(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isObj(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{class-string, class-string, class-string} $value
     */
    public static function isAssocTrioOfCls(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isCls(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{interface-string, interface-string, interface-string} $value
     */
    public static function isAssocTrioOfIfc(mixed $value): bool
    {
        return static::isAssocTrioOf($value, static::isIfc(...));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{TObject, TObject, TObject} $value
     */
    public static function isAssocTrioOfObjOf(mixed $value, string $class): bool
    {
        return static::isAssocTrioOf($value, static fn (mixed $v): bool => static::isObjOf($v, $class));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{class-string<TObject>, class-string<TObject>, class-string<TObject>} $value
     */
    public static function isAssocTrioOfClsOf(mixed $value, string $class): bool
    {
        return static::isAssocTrioOf($value, static fn (mixed $v): bool => static::isClsOf($v, $class));
    }
}
