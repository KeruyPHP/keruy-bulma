<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsActive;
use KeruyPHP\KeruyBulma\Elements\Classes\IsHoverable;
use KeruyPHP\KeruyBulma\Elements\Classes\IsRight;
use KeruyPHP\KeruyBulma\Elements\Classes\IsUp;

class Dropdown extends Element
{
    use IsActive;
    use IsHoverable;
    use IsRight;
    use IsUp;
}
