<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this heroHead()
 * @method $this heroBody()
 * @method $this heroFoot()
 */
class Heros extends Element
{
    public function hero(): Hero
    {
        $this->el->class('hero');
        return new Hero($this->el);
    }
}
