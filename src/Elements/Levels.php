<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this levelLeft()
 * @method $this levelRight()
 */
class Levels extends Element
{
    public function level(): Level
    {
        $this->el->class('level');
        return new Level($this->el);
    }

    public function levelItem(): LevelItem
    {
        $this->el->class('level-item');
        return new LevelItem($this->el);
    }
}
