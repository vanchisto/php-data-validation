<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits;

use Vanchisto\Data\Validation\Traits\ArrRecOf\ArrRecLenOfTrait;
use Vanchisto\Data\Validation\Traits\ArrRecOf\ArrRecOfTrait;
use Vanchisto\Data\Validation\Traits\ArrRecOf\ArrRecPairOfTrait;
use Vanchisto\Data\Validation\Traits\ArrRecOf\ArrRecQuadOfTrait;
use Vanchisto\Data\Validation\Traits\ArrRecOf\ArrRecSoloOfTrait;
use Vanchisto\Data\Validation\Traits\ArrRecOf\ArrRecTrioOfTrait;

trait ArrRecOfTraits
{
    use ArrRecOfTrait;
    use ArrRecLenOfTrait;
    use ArrRecSoloOfTrait;
    use ArrRecPairOfTrait;
    use ArrRecTrioOfTrait;
    use ArrRecQuadOfTrait;
}
