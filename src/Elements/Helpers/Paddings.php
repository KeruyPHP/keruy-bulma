<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements\Helpers;

use KeruyPHP\KeruyBulma\Element;

class Paddings extends Element
{
    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Paddings
     */
    public function padding(string $class = 'auto'): static
    {
        $this->el->class('p-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Paddings
     */
    public function paddingBottom(string $class = 'auto'): static
    {
        $this->el->class('pb-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Paddings
     */
    public function paddingLeft(string $class = 'auto'): static
    {
        $this->el->class('pl-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Paddings
     */
    public function paddingLeftAndRight(string $class = 'auto'): static
    {
        $this->el->class('px-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Paddings
     */
    public function paddingRight(string $class = 'auto'): static
    {
        $this->el->class('pr-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Paddings
     */
    public function paddingTop(string $class = 'auto'): static
    {
        $this->el->class('pt-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Paddings
     */
    public function paddingTopAndBottom(string $class = 'auto'): static
    {
        $this->el->class('py-' . $class);
        return $this;
    }
}
