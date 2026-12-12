<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsColors;
use KeruyPHP\KeruyBulma\Elements\Classes\IsLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\IsMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSmall;

/**
 * @method $this isHalfheight()
 * @method $this isFullheight()
 * @method $this isFullheightWithNavbar()
 */
class Hero extends Element
{
    use IsColors;
    use IsSmall;
    use IsMedium;
    use IsLarge;
}
