<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits;

use Vanchisto\Data\Validation\Traits\ArrOf\ArrLenOfTrait;
use Vanchisto\Data\Validation\Traits\ArrOf\ArrOfTrait;
use Vanchisto\Data\Validation\Traits\ArrOf\ArrPairOfTrait;
use Vanchisto\Data\Validation\Traits\ArrOf\ArrQuadOfTrait;
use Vanchisto\Data\Validation\Traits\ArrOf\ArrSoloOfTrait;
use Vanchisto\Data\Validation\Traits\ArrOf\ArrTrioOfTrait;

trait ArrOfTraits
{
    use ArrOfTrait;
    use ArrLenOfTrait;
    use ArrSoloOfTrait;
    use ArrPairOfTrait;
    use ArrTrioOfTrait;
    use ArrQuadOfTrait;
}
