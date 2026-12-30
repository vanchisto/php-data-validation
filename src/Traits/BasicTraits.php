<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits;

use Vanchisto\Data\Validation\Traits\Basic\ArrRecTrait;
use Vanchisto\Data\Validation\Traits\Basic\ArrTrait;
use Vanchisto\Data\Validation\Traits\Basic\AssocTrait;
use Vanchisto\Data\Validation\Traits\Basic\BoolTrait;
use Vanchisto\Data\Validation\Traits\Basic\FloatTrait;
use Vanchisto\Data\Validation\Traits\Basic\IntTrait;
use Vanchisto\Data\Validation\Traits\Basic\ListTrait;
use Vanchisto\Data\Validation\Traits\Basic\MiscTrait;
use Vanchisto\Data\Validation\Traits\Basic\NumTrait;
use Vanchisto\Data\Validation\Traits\Basic\ObjTrait;
use Vanchisto\Data\Validation\Traits\Basic\StrTrait;

trait BasicTraits
{
    use BoolTrait;
    use IntTrait;
    use FloatTrait;
    use NumTrait;
    use StrTrait;
    use MiscTrait;
    use ArrTrait;
    use ListTrait;
    use AssocTrait;
    use ArrRecTrait;
    use ObjTrait;
}
