<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsAlignment;
use KeruyPHP\KeruyBulma\Elements\Classes\IsBoxed;
use KeruyPHP\KeruyBulma\Elements\Classes\IsColors;
use KeruyPHP\KeruyBulma\Elements\Classes\IsFullwidth;
use KeruyPHP\KeruyBulma\Elements\Classes\IsRight;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSizes;

/**
 * @method $this hasName()
 */
class File extends Element
{
    use IsRight;
    use IsFullwidth;
    use IsBoxed;
    use IsColors;
    use IsSizes;
    use IsAlignment;
}
