<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements\Helpers;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this hasTextCentered()
 * @method $this hasTextJustified()
 * @method $this hasTextLeft()
 * @method $this hasTextRight()
 */
class Alignments extends Element
{
    /**
     * @param string $class One of: desktop, desktop-only, fullhd, mobile, tablet,
     *     tablet-only, touch, widescreen, widescreen-only.
     * @return Alignments
     */
    public function hasTextCenteredResponsive(string $class = ''): static
    {
        $this->el->class('has-text-centered-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: desktop, desktop-only, fullhd, mobile, tablet,
     *     tablet-only, touch, widescreen, widescreen-only.
     * @return Alignments
     */
    public function hasTextJustifiedResponsive(string $class = ''): static
    {
        $this->el->class('has-text-justified-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: desktop, desktop-only, fullhd, mobile, tablet,
     *     tablet-only, touch, widescreen, widescreen-only.
     * @return Alignments
     */
    public function hasTextLeftResponsive(string $class = ''): static
    {
        $this->el->class('has-text-left-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: desktop, desktop-only, fullhd, mobile, tablet,
     *     tablet-only, touch, widescreen, widescreen-only.
     * @return Alignments
     */
    public function hasTextRightResponsive(string $class = ''): static
    {
        $this->el->class('has-text-right-' . $class);
        return $this;
    }
}
