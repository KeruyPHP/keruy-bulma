<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsArrowless;
use KeruyPHP\KeruyBulma\Elements\Classes\IsExpanded;
use KeruyPHP\KeruyBulma\Elements\Classes\IsTab;

class NavbarLink extends Element
{
    use IsExpanded;
    use IsTab;
    use IsArrowless;
}
