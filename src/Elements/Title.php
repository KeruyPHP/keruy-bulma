<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsH;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSpaced;

class Title extends Element
{
    use IsH;
    use IsSpaced;
}
