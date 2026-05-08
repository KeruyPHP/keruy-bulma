<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\hasAddons;
use KeruyPHP\KeruyBulma\Elements\Classes\hasAddonsCentered;
use KeruyPHP\KeruyBulma\Elements\Classes\hasAddonsRight;
use KeruyPHP\KeruyBulma\Elements\Classes\isGrouped;
use KeruyPHP\KeruyBulma\Elements\Classes\isGroupedCentered;
use KeruyPHP\KeruyBulma\Elements\Classes\isGroupedMultiline;
use KeruyPHP\KeruyBulma\Elements\Classes\isGroupedRight;
use KeruyPHP\KeruyBulma\Elements\Classes\isHorizontal;

class Field extends Element
{
    use isGrouped;
    use isGroupedMultiline;
    use isGroupedCentered;
    use isGroupedRight;
    use isHorizontal;
    use hasAddons;
    use hasAddonsCentered;
    use hasAddonsRight;
}