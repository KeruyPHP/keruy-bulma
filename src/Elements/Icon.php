<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\HasTextColor;
use KeruyPHP\KeruyBulma\Elements\Classes\IsLeft;
use KeruyPHP\KeruyBulma\Elements\Classes\IsRight;

class Icon extends Element
{
    use HasTextColor;
    use IsLeft;
    use IsRight;
}
