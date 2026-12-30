<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation;

use Vanchisto\Data\Validation\Traits\ArrOfTraits;
use Vanchisto\Data\Validation\Traits\ArrRecOfTraits;
use Vanchisto\Data\Validation\Traits\AssocOfTraits;
use Vanchisto\Data\Validation\Traits\BasicTraits;
use Vanchisto\Data\Validation\Traits\ExceptionTrait;
use Vanchisto\Data\Validation\Traits\ListOfTraits;
use Vanchisto\Data\Validation\Traits\OrNullTraits;

class Validation
{
    use BasicTraits;
    use OrNullTraits;
    use ArrOfTraits;
    use ListOfTraits;
    use AssocOfTraits;
    use ArrRecOfTraits;
    use ExceptionTrait;
}
