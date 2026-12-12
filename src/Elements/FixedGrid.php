<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this hasAutoCount()
 */
class FixedGrid extends Element
{
    public function hasNCols(): FixedGridHasNCols
    {
        return new FixedGridHasNCols($this->el);
    }
}
