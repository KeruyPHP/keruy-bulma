<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\HasShadow;
use KeruyPHP\KeruyBulma\Elements\Classes\IsColors;
use KeruyPHP\KeruyBulma\Elements\Classes\IsFixedBottom;
use KeruyPHP\KeruyBulma\Elements\Classes\IsFixedTop;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSpaced;
use KeruyPHP\KeruyBulma\Elements\Classes\IsTransparent;

class Navbar extends Element
{
    use HasShadow;
    use IsColors;
    use IsFixedBottom;
    use IsFixedTop;
    use IsSpaced;
    use IsTransparent;
}
