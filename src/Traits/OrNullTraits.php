<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits;

use Vanchisto\Data\Validation\Traits\OrNull\ArrOrNullTrait;
use Vanchisto\Data\Validation\Traits\OrNull\ArrRecOrNullTrait;
use Vanchisto\Data\Validation\Traits\OrNull\AssocOrNullTrait;
use Vanchisto\Data\Validation\Traits\OrNull\BoolOrNullTrait;
use Vanchisto\Data\Validation\Traits\OrNull\FloatOrNullTrait;
use Vanchisto\Data\Validation\Traits\OrNull\IntOrNullTrait;
use Vanchisto\Data\Validation\Traits\OrNull\ListOrNullTrait;
use Vanchisto\Data\Validation\Traits\OrNull\MiscOrNullTrait;
use Vanchisto\Data\Validation\Traits\OrNull\NumOrNullTrait;
use Vanchisto\Data\Validation\Traits\OrNull\ObjOrNullTrait;
use Vanchisto\Data\Validation\Traits\OrNull\StrOrNullTrait;

trait OrNullTraits
{
    use BoolOrNullTrait;
    use IntOrNullTrait;
    use FloatOrNullTrait;
    use NumOrNullTrait;
    use StrOrNullTrait;
    use MiscOrNullTrait;
    use ArrOrNullTrait;
    use ListOrNullTrait;
    use AssocOrNullTrait;
    use ArrRecOrNullTrait;
    use ObjOrNullTrait;
}
