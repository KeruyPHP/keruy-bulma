<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\HasSeparator;
use KeruyPHP\KeruyBulma\Elements\Classes\IsAlignment;
use KeruyPHP\KeruyBulma\Elements\Classes\IsLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\IsMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSmall;

class Breadcrumb extends Element
{
    use IsAlignment;
    use HasSeparator;
    use IsSmall;
    use IsMedium;
    use IsLarge;
}
