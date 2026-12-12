<?php

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

class Tabler extends Element
{
    public function iconsFilled(): TablerIconsFilled
    {
        return new TablerIconsFilled($this->el);
    }

    public function iconsOutline(): TablerIconsOutline
    {
        return new TablerIconsOutline($this->el);
    }
}
