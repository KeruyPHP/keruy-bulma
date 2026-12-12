<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\AreLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\AreMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\HasAddons;

class Tags extends Element
{
    use AreLarge;
    use AreMedium;
    use HasAddons;
}
