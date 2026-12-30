<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits;

use Vanchisto\Data\Validation\Traits\ListOf\ListLenOfTrait;
use Vanchisto\Data\Validation\Traits\ListOf\ListOfTrait;
use Vanchisto\Data\Validation\Traits\ListOf\ListPairOfTrait;
use Vanchisto\Data\Validation\Traits\ListOf\ListQuadOfTrait;
use Vanchisto\Data\Validation\Traits\ListOf\ListSoloOfTrait;
use Vanchisto\Data\Validation\Traits\ListOf\ListTrioOfTrait;

trait ListOfTraits
{
    use ListOfTrait;
    use ListLenOfTrait;
    use ListSoloOfTrait;
    use ListPairOfTrait;
    use ListTrioOfTrait;
    use ListQuadOfTrait;
}
