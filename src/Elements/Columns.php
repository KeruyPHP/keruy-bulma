<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsCentered;

/**
 * @method $this isMobile()
 * @method $this isDesktop()
 * @method $this isGapless()
 * @method $this isVcentered()
 * @method $this isMultiline()
 */
class Columns extends Element
{
    use IsCentered;

    public function gap(): ColumnsGap
    {
        return new ColumnsGap($this->el);
    }
}
