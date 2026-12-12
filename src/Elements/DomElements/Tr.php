<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements\DomElements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsColors;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSelected;

class Tr extends Element
{
    use IsSelected;
    use IsColors;
}
