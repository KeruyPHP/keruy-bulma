<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements\DomElements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isColors;
use KeruyPHP\KeruyBulma\Elements\Classes\isSelected;

class Tr extends Element
{
    use isSelected;
    use isColors;
}