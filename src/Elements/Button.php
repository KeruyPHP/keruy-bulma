<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsActive;
use KeruyPHP\KeruyBulma\Elements\Classes\IsAlignment;
use KeruyPHP\KeruyBulma\Elements\Classes\IsColors;
use KeruyPHP\KeruyBulma\Elements\Classes\IsDisabled;
use KeruyPHP\KeruyBulma\Elements\Classes\IsFullwidth;
use KeruyPHP\KeruyBulma\Elements\Classes\IsResponsive;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSelected;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSizes;
use KeruyPHP\KeruyBulma\Elements\Classes\IsStates;
use KeruyPHP\KeruyBulma\Elements\Classes\IsStatic;
use KeruyPHP\KeruyBulma\Elements\Classes\IsStyles;

class Button extends Element
{
    use IsColors;
    use IsSizes;
    use IsAlignment;
    use IsFullwidth;
    use IsResponsive;
    use IsStates;
    use IsStatic;
    use IsActive;
    use IsStyles;
    use IsDisabled;
    use IsSelected;
}
