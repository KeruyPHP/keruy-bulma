<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isColors;
use KeruyPHP\KeruyBulma\Elements\Classes\isDelete;
use KeruyPHP\KeruyBulma\Elements\Classes\isHoverable;
use KeruyPHP\KeruyBulma\Elements\Classes\isLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\isMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\isNormal;
use KeruyPHP\KeruyBulma\Elements\Classes\isRounded;

class Tag extends Element
{
    use isColors;
    use isHoverable;
    use isMedium;
    use isLarge;
    use isNormal;
    use isRounded;
    use isDelete;
}