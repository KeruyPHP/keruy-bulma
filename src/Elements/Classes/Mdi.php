<?php

namespace KeruyPHP\KeruyBulma\Elements\Classes;

use KeruyPHP\KeruyBulma\Elements\MdiColor;
use KeruyPHP\KeruyBulma\Elements\MdiFlip;
use KeruyPHP\KeruyBulma\Elements\MdiIcon;
use KeruyPHP\KeruyBulma\Elements\MdiRotate;
use KeruyPHP\KeruyBulma\Elements\MdiSizes;
use KeruyPHP\KeruyHtml\HtmlElement;

trait Mdi
{
    public function color(): MdiColor
    {
        return new MdiColor($this->el);
    }

    public function flip(): MdiFlip
    {
        return new MdiFlip($this->el);
    }

    public function icon(): MdiIcon
    {
        return new MdiIcon($this->el);
    }

    public function mdiEnd(): HtmlElement
    {
        return $this->el;
    }

    public function rotate(): MdiRotate
    {
        return new MdiRotate($this->el);
    }

    public function sizes(): MdiSizes
    {
        return new MdiSizes($this->el);
    }
}
