<?php

namespace KeruyPHP\KeruyBulma\Elements\Classes;

use KeruyPHP\KeruyBulma\Elements\FaAnimations;
use KeruyPHP\KeruyBulma\Elements\FaIconFree720;
use KeruyPHP\KeruyBulma\Elements\FaInverse;
use KeruyPHP\KeruyBulma\Elements\FaSizes;
use KeruyPHP\KeruyBulma\Elements\FaStack;
use KeruyPHP\KeruyBulma\Elements\FaTransform;
use KeruyPHP\KeruyBulma\Elements\FaWidth;
use KeruyPHP\KeruyHtml\HtmlElement;

trait Fa
{
    public function animations(): FaAnimations
    {
        return new FaAnimations($this->el);
    }

    public function faEnd(): HtmlElement
    {
        return $this->el;
    }

    public function iconFree(): FaIconFree720
    {
        return new FaIconFree720($this->el);
    }

    public function inverse(): FaInverse
    {
        return new FaInverse($this->el);
    }

    public function sizes(): FaSizes
    {
        return new FaSizes($this->el);
    }

    public function stack(): FaStack
    {
        return new FaStack($this->el);
    }

    public function transform(): FaTransform
    {
        return new FaTransform($this->el);
    }

    public function width(): FaWidth
    {
        return new FaWidth($this->el);
    }
}
