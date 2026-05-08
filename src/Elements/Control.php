<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\hasIcons;
use KeruyPHP\KeruyBulma\Elements\Classes\isExpanded;

class Control extends Element
{
    use hasIcons;
    use isExpanded;
}