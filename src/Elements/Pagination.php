<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isCentered;
use KeruyPHP\KeruyBulma\Elements\Classes\isLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\isMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\isRight;
use KeruyPHP\KeruyBulma\Elements\Classes\isRounded;
use KeruyPHP\KeruyBulma\Elements\Classes\isSmall;

class Pagination extends Element
{
    use isCentered;
    use isRight;
    use isRounded;
    use isSmall;
    use isLarge;
    use isMedium;
}