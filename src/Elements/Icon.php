<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\hasTextColor;
use KeruyPHP\KeruyBulma\Elements\Classes\isLeft;
use KeruyPHP\KeruyBulma\Elements\Classes\isRight;

class Icon extends Element
{
    use hasTextColor;
    use isLeft;
    use isRight;
}