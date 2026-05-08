<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isActive;
use KeruyPHP\KeruyBulma\Elements\Classes\isHoverable;
use KeruyPHP\KeruyBulma\Elements\Classes\isRight;
use KeruyPHP\KeruyBulma\Elements\Classes\isUp;

class Dropdown extends Element
{
    use isActive;
    use isHoverable;
    use isRight;
    use isUp;
}