<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\areLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\areMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\hasAddons;

class Tags extends Element
{
    use areLarge;
    use areMedium;
    use hasAddons;
}