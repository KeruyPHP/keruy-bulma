<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsColors;
use KeruyPHP\KeruyBulma\Elements\Classes\IsFullwidth;
use KeruyPHP\KeruyBulma\Elements\Classes\IsMultiple;
use KeruyPHP\KeruyBulma\Elements\Classes\IsRounded;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSizes;
use KeruyPHP\KeruyBulma\Elements\Classes\IsStates;

class Select extends Element
{
    use IsFullwidth;
    use IsMultiple;
    use IsColors;
    use IsRounded;
    use IsSizes;
    use IsStates;
}
