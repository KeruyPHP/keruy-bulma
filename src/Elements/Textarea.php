<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\hasFixedSize;
use KeruyPHP\KeruyBulma\Elements\Classes\isColors;
use KeruyPHP\KeruyBulma\Elements\Classes\isSizes;
use KeruyPHP\KeruyBulma\Elements\Classes\isStates;

class Textarea extends Element
{
    use isColors;
    use isSizes;
    use isStates;
    use hasFixedSize;
}