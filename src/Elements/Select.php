<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isColors;
use KeruyPHP\KeruyBulma\Elements\Classes\isFullwidth;
use KeruyPHP\KeruyBulma\Elements\Classes\isMultiple;
use KeruyPHP\KeruyBulma\Elements\Classes\isRounded;
use KeruyPHP\KeruyBulma\Elements\Classes\isSizes;
use KeruyPHP\KeruyBulma\Elements\Classes\isStates;

class Select extends Element
{
    use isFullwidth;
    use isMultiple;
    use isColors;
    use isRounded;
    use isSizes;
    use isStates;
}