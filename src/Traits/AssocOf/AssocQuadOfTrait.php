<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\AssocOf;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait AssocQuadOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @return bool
     * @phpstan-assert-if-true array{mixed, mixed, mixed, mixed} $value
     */
    public static function isAssocQuadOf(mixed $value, callable $validator): bool
    {
        if (!static::isAssocQuad($value)) {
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
     * @phpstan-assert-if-true array{bool, bool, bool, bool} $value
     */
    public static function isAssocQuadOfBool(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isBool(...));
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{int, int, int, int} $value
     */
    public static function isAssocQuadOfInt(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-int, non-negative-int, non-negative-int, non-negative-int} $value
     */
    public static function isAssocQuadOfUInt(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isUInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int, positive-int, positive-int, positive-int} $value
     */
    public static function isAssocQuadOfPosInt(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isPosInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-int, negative-int, negative-int, negative-int} $value
     */
    public static function isAssocQuadOfNegInt(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isNegInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int, positive-int, positive-int, positive-int} $value
     */
    public static function isAssocQuadOfIntId(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isIntId(...));
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{float, float, float, float} $value
     */
    public static function isAssocQuadOfFloat(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-float, non-negative-float, non-negative-float, non-negative-float} $value
     */
    public static function isAssocQuadOfUFloat(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isUFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-float, positive-float, positive-float, positive-float} $value
     */
    public static function isAssocQuadOfPosFloat(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isPosFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-float, negative-float, negative-float, negative-float} $value
     */
    public static function isAssocQuadOfNegFloat(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isNegFloat(...));
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{int|float, int|float, int|float, int|float} $value
     */
    public static function isAssocQuadOfNum(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-int|non-negative-float, non-negative-int|non-negative-float, non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function isAssocQuadOfUNum(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isUNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int|positive-float, positive-int|positive-float, positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function isAssocQuadOfPosNum(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isPosNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-int|negative-float, negative-int|negative-float, negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function isAssocQuadOfNegNum(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isNegNum(...));
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{string, string, string, string} $value
     */
    public static function isAssocQuadOfStr(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isStr(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string, non-empty-string, non-empty-string, non-empty-string} $value
     */
    public static function isAssocQuadOfStrLen(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isStrLen(...));
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{resource, resource, resource, resource} $value
     */
    public static function isAssocQuadOfRes(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isRes(...));
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{object, object, object, object} $value
     */
    public static function isAssocQuadOfObj(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isObj(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{class-string, class-string, class-string, class-string} $value
     */
    public static function isAssocQuadOfCls(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isCls(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{interface-string, interface-string, interface-string, interface-string} $value
     */
    public static function isAssocQuadOfIfc(mixed $value): bool
    {
        return static::isAssocQuadOf($value, static::isIfc(...));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{TObject, TObject, TObject, TObject} $value
     */
    public static function isAssocQuadOfObjOf(mixed $value, string $class): bool
    {
        return static::isAssocQuadOf($value, static fn (mixed $v): bool => static::isObjOf($v, $class));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{class-string<TObject>, class-string<TObject>, class-string<TObject>, class-string<TObject>} $value
     */
    public static function isAssocQuadOfClsOf(mixed $value, string $class): bool
    {
        return static::isAssocQuadOf($value, static fn (mixed $v): bool => static::isClsOf($v, $class));
    }
}
