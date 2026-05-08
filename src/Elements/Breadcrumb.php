<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\hasSeparator;
use KeruyPHP\KeruyBulma\Elements\Classes\isAlignment;
use KeruyPHP\KeruyBulma\Elements\Classes\isLarge;
use KeruyPHP\KeruyBulma\Elements\Classes\isMedium;
use KeruyPHP\KeruyBulma\Elements\Classes\isSmall;

class Breadcrumb extends Element
{
    use isAlignment;
    use hasSeparator;
    use isSmall;
    use isMedium;
    use isLarge;
}