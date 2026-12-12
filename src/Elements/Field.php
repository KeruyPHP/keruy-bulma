<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\HasAddons;
use KeruyPHP\KeruyBulma\Elements\Classes\HasAddonsCentered;
use KeruyPHP\KeruyBulma\Elements\Classes\HasAddonsRight;
use KeruyPHP\KeruyBulma\Elements\Classes\IsGrouped;
use KeruyPHP\KeruyBulma\Elements\Classes\IsGroupedCentered;
use KeruyPHP\KeruyBulma\Elements\Classes\IsGroupedMultiline;
use KeruyPHP\KeruyBulma\Elements\Classes\IsGroupedRight;
use KeruyPHP\KeruyBulma\Elements\Classes\IsHorizontal;

class Field extends Element
{
    use IsGrouped;
    use IsGroupedMultiline;
    use IsGroupedCentered;
    use IsGroupedRight;
    use IsHorizontal;
    use HasAddons;
    use HasAddonsCentered;
    use HasAddonsRight;
}
