<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isColors;
use KeruyPHP\KeruyBulma\Elements\Classes\isLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\isMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\isSmall;

/**
 * @method $this isHalfheight()
 * @method $this isFullheight()
 * @method $this isFullheightWithNavbar()
 */
class Hero extends Element
{
    use isColors;
    use isSmall;
    use isMedium;
    use isLarge;
}