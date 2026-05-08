<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isColors;
use KeruyPHP\KeruyBulma\Elements\Classes\isLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\isMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\isRounded;
use KeruyPHP\KeruyBulma\Elements\Classes\isSmall;
use KeruyPHP\KeruyBulma\Elements\Classes\isStates;
use KeruyPHP\KeruyBulma\Elements\Classes\isStatic;

class Input extends Element
{
    use isColors;
    use isSmall;
    use isMedium;
    use isLarge;
    use isRounded;
    use isStates;
    use isStatic;
}