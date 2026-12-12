<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsColors;
use KeruyPHP\KeruyBulma\Elements\Classes\IsLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\IsMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\IsRounded;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSmall;
use KeruyPHP\KeruyBulma\Elements\Classes\IsStates;
use KeruyPHP\KeruyBulma\Elements\Classes\IsStatic;

class Input extends Element
{
    use IsColors;
    use IsSmall;
    use IsMedium;
    use IsLarge;
    use IsRounded;
    use IsStates;
    use IsStatic;
}
