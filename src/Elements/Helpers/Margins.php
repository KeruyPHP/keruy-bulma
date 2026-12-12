<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements\Helpers;

use KeruyPHP\KeruyBulma\Element;

class Margins extends Element
{
    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Margins
     */
    public function margin(string $class = 'auto'): static
    {
        $this->el->class('m-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Margins
     */
    public function marginBottom(string $class = 'auto'): static
    {
        $this->el->class('mb-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Margins
     */
    public function marginLeft(string $class = 'auto'): static
    {
        $this->el->class('ml-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Margins
     */
    public function marginLeftAndRight(string $class = 'auto'): static
    {
        $this->el->class('mx-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Margins
     */
    public function marginRight(string $class = 'auto'): static
    {
        $this->el->class('mr-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Margins
     */
    public function marginTop(string $class = 'auto'): static
    {
        $this->el->class('mt-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: 0-6. Default: auto
     * @return Margins
     */
    public function marginTopAndBottom(string $class = 'auto'): static
    {
        $this->el->class('my-' . $class);
        return $this;
    }
}
