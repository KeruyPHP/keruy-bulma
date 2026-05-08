<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\hasShadow;
use KeruyPHP\KeruyBulma\Elements\Classes\isColors;
use KeruyPHP\KeruyBulma\Elements\Classes\isFixedBottom;
use KeruyPHP\KeruyBulma\Elements\Classes\isFixedTop;
use KeruyPHP\KeruyBulma\Elements\Classes\isSpaced;
use KeruyPHP\KeruyBulma\Elements\Classes\isTransparent;

class Navbar extends Element
{
    use hasShadow;
    use isColors;
    use isFixedBottom;
    use isFixedTop;
    use isSpaced;
    use isTransparent;
}