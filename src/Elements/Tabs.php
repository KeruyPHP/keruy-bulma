<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsBoxed;
use KeruyPHP\KeruyBulma\Elements\Classes\IsCentered;
use KeruyPHP\KeruyBulma\Elements\Classes\IsFullwidth;
use KeruyPHP\KeruyBulma\Elements\Classes\IsLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\IsMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\IsRight;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSmall;
use KeruyPHP\KeruyBulma\Elements\Classes\IsToggle;

class Tabs extends Element
{
    use IsBoxed;
    use IsCentered;
    use IsLarge;
    use IsMedium;
    use IsRight;
    use IsSmall;
    use IsToggle;
    use IsFullwidth;
}
