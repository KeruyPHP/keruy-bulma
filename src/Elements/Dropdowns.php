<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this dropdownContent()
 * @method $this dropdownDivider()
 * @method $this dropdownItem()
 * @method $this dropdownMenu()
 * @method $this dropdownTrigger()
 */
class Dropdowns extends Element
{
    public function dropdown(): Dropdown
    {
        $this->el->class('dropdown');
        return new Dropdown($this->el);
    }
}
