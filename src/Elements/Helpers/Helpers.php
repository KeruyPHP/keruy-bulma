<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements\Helpers;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\IsActive;

/**
 * @method $this isClearfix()
 * @method $this isPulledLeft()
 * @method $this isPulledRight()
 * @method $this isOverlay()
 * @method $this isClipped()
 * @method $this isRadiusless()
 * @method $this isShadowless()
 * @method $this isUnselectable()
 * @method $this isClickable()
 * @method $this isRelative()
 */
class Helpers extends Element
{
    use IsActive;

    public function alignments(): Alignments
    {
        return new Alignments($this->el);
    }

    public function backgroundColor(): HasBackgroundColor
    {
        return new HasBackgroundColor($this->el);
    }

    public function display(): Display
    {
        return new Display($this->el);
    }

    public function flexbox(): Flexbox
    {
        return new Flexbox($this->el);
    }

    public function fontFamily(): FontFamily
    {
        return new FontFamily($this->el);
    }

    public function margins(): Margins
    {
        return new Margins($this->el);
    }

    public function paddings(): Paddings
    {
        return new Paddings($this->el);
    }

    public function sizes(): Sizes
    {
        return new Sizes($this->el);
    }

    public function textColor(): HasTextColor
    {
        return new HasTextColor($this->el);
    }

    public function textTransformation(): TextTransformation
    {
        return new TextTransformation($this->el);
    }

    public function textWeight(): TextWeight
    {
        return new TextWeight($this->el);
    }
}
