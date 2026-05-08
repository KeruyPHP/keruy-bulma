<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\isAlignment;
use KeruyPHP\KeruyBulma\Elements\Classes\isBoxed;
use KeruyPHP\KeruyBulma\Elements\Classes\isColors;
use KeruyPHP\KeruyBulma\Elements\Classes\isFullwidth;
use KeruyPHP\KeruyBulma\Elements\Classes\isRight;
use KeruyPHP\KeruyBulma\Elements\Classes\isSizes;

/**
 * @method $this hasName()
 */
class File extends Element
{
    use isRight;
    use isFullwidth;
    use isBoxed;
    use isColors;
    use isSizes;
    use isAlignment;
}