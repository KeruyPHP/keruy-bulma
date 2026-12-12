<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsCentered;
use KeruyPHP\KeruyBulma\Elements\Classes\IsLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\IsMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\IsRight;
use KeruyPHP\KeruyBulma\Elements\Classes\IsRounded;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSmall;

class Pagination extends Element
{
    use IsCentered;
    use IsRight;
    use IsRounded;
    use IsSmall;
    use IsLarge;
    use IsMedium;
}
