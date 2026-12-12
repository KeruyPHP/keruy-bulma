<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements\Helpers;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this isInvisible()
 * @method $this isHidden()
 * @method $this isSrOnly()
 */
class Display extends Element
{
    public function hide(): Hide
    {
        return new Hide($this->el);
    }

    public function show(): Show
    {
        return new Show($this->el);
    }
}
