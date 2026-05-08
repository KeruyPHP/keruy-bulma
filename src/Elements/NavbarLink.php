<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isArrowless;
use KeruyPHP\KeruyBulma\Elements\Classes\isExpanded;
use KeruyPHP\KeruyBulma\Elements\Classes\isTab;

class NavbarLink extends Element
{
    use isExpanded;
    use isTab;
    use isArrowless;
}