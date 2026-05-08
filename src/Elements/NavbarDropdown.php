<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isBoxed;
use KeruyPHP\KeruyBulma\Elements\Classes\isRight;

class NavbarDropdown extends Element
{
    use isBoxed;
    use isRight;
}