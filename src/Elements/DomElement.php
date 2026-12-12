<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\DomElements\Body;
use KeruyPHP\KeruyBulma\Elements\DomElements\Html;
use KeruyPHP\KeruyBulma\Elements\DomElements\Img;
use KeruyPHP\KeruyBulma\Elements\DomElements\Ol;
use KeruyPHP\KeruyBulma\Elements\DomElements\Td;
use KeruyPHP\KeruyBulma\Elements\DomElements\Th;
use KeruyPHP\KeruyBulma\Elements\DomElements\Tr;

class DomElement extends Element
{
    public function body(): Body
    {
        return new Body($this->el);
    }

    public function html(): Html
    {
        return new Html($this->el);
    }

    public function img(): Img
    {
        return new Img($this->el);
    }

    public function ol(): Ol
    {
        return new Ol($this->el);
    }

    public function td(): Td
    {
        return new Td($this->el);
    }

    public function th(): Th
    {
        return new Th($this->el);
    }

    public function tr(): Tr
    {
        return new Tr($this->el);
    }
}
