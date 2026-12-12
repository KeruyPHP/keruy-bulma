<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsColors;
use KeruyPHP\KeruyBulma\Elements\Classes\IsDelete;
use KeruyPHP\KeruyBulma\Elements\Classes\IsHoverable;
use KeruyPHP\KeruyBulma\Elements\Classes\IsLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\IsMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\IsNormal;
use KeruyPHP\KeruyBulma\Elements\Classes\IsRounded;

class Tag extends Element
{
    use IsColors;
    use IsHoverable;
    use IsMedium;
    use IsLarge;
    use IsNormal;
    use IsRounded;
    use IsDelete;
}
