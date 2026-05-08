<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isBoxed;
use KeruyPHP\KeruyBulma\Elements\Classes\isCentered;
use KeruyPHP\KeruyBulma\Elements\Classes\isFullwidth;
use KeruyPHP\KeruyBulma\Elements\Classes\isLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\isMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\isRight;
use KeruyPHP\KeruyBulma\Elements\Classes\isSmall;
use KeruyPHP\KeruyBulma\Elements\Classes\isToggle;

class Tabs extends Element
{
    use isBoxed;
    use isCentered;
    use isLarge;
    use isMedium;
    use isRight;
    use isSmall;
    use isToggle;
    use isFullwidth;
}