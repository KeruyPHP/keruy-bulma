<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isH;
use KeruyPHP\KeruyBulma\Elements\Classes\isSpaced;

class Subtitle extends Element
{
    use isH;
    use isSpaced;
}