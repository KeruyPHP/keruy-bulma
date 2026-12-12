<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this messageBody()
 * @method $this messageHeader()
 */
class Messages extends Element
{
    public function message(): Message
    {
        $this->el->class('message');
        return new Message($this->el);
    }
}
