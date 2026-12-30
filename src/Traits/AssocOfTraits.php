<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits;

use Vanchisto\Data\Validation\Traits\AssocOf\AssocLenOfTrait;
use Vanchisto\Data\Validation\Traits\AssocOf\AssocOfTrait;
use Vanchisto\Data\Validation\Traits\AssocOf\AssocPairOfTrait;
use Vanchisto\Data\Validation\Traits\AssocOf\AssocQuadOfTrait;
use Vanchisto\Data\Validation\Traits\AssocOf\AssocSoloOfTrait;
use Vanchisto\Data\Validation\Traits\AssocOf\AssocTrioOfTrait;

trait AssocOfTraits
{
    use AssocOfTrait;
    use AssocLenOfTrait;
    use AssocSoloOfTrait;
    use AssocPairOfTrait;
    use AssocTrioOfTrait;
    use AssocQuadOfTrait;
}
