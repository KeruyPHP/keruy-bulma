<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

class Fields extends Element
{
    public function field(): Field
    {
        $this->el->class('field');
        return new Field($this->el);
    }

    public function fieldBody(): static
    {
        $this->el->class('field-body');
        return $this;
    }

    public function fieldLabel(): FieldLabel
    {
        $this->el->class('field-label');
        return new FieldLabel($this->el);
    }
}
