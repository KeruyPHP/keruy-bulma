<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\HasFixedSize;
use KeruyPHP\KeruyBulma\Elements\Classes\IsColors;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSizes;
use KeruyPHP\KeruyBulma\Elements\Classes\IsStates;

class Textarea extends Element
{
    use IsColors;
    use IsSizes;
    use IsStates;
    use HasFixedSize;
}
