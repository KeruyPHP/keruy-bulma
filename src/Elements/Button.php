<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isActive;
use KeruyPHP\KeruyBulma\Elements\Classes\isAlignment;
use KeruyPHP\KeruyBulma\Elements\Classes\isColors;
use KeruyPHP\KeruyBulma\Elements\Classes\isDisabled;
use KeruyPHP\KeruyBulma\Elements\Classes\isFullwidth;
use KeruyPHP\KeruyBulma\Elements\Classes\isResponsive;
use KeruyPHP\KeruyBulma\Elements\Classes\isSelected;
use KeruyPHP\KeruyBulma\Elements\Classes\isSizes;
use KeruyPHP\KeruyBulma\Elements\Classes\isStates;
use KeruyPHP\KeruyBulma\Elements\Classes\isStatic;
use KeruyPHP\KeruyBulma\Elements\Classes\isStyles;

class Button extends Element
{
    use isColors;
    use isSizes;
    use isAlignment;
    use isFullwidth;
    use isResponsive;
    use isStates;
    use isStatic;
    use isActive;
    use isStyles;
    use isDisabled;
    use isSelected;
}