<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements\Helpers;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this isSize_0()
 * @method $this isSize_1()
 * @method $this isSize_2()
 * @method $this isSize_3()
 * @method $this isSize_4()
 * @method $this isSize_5()
 * @method $this isSize_6()
 * @method $this isSize_7()
 */
class Sizes extends Element
{
    /**
     * @param string $class One of: 1-7
     * @param string $viewport One of: mobile|touch|tablet|desktop|widescreen|fullhd
     * @return Sizes
     */
    public function isSizeResponsive(string $class, string $viewport): static
    {
        $this->el->class('is-size-' . $class . '-' . $viewport);
        return $this;
    }
}
