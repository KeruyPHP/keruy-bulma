<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements\Helpers;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this isBlock()
 * @method $this isFlex()
 * @method $this isInline()
 * @method $this isInlineBlock()
 * @method $this isInlineFlex()
 */
class Show extends Element
{
    /**
     * @param string $class One of: desktop, desktop-only, fullhd, mobile, tablet,
     *     tablet-only, touch, widescreen, widescreen-only.
     * @return Show
     */
    public function isBlockResponsive(string $class = ''): static
    {
        $this->el->class('is-block-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: desktop, desktop-only, fullhd, mobile, tablet,
     *     tablet-only, touch, widescreen, widescreen-only.
     * @return Show
     */
    public function isFlexResponsive(string $class = ''): static
    {
        $this->el->class('is-flex-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: desktop, desktop-only, fullhd, mobile, tablet,
     *     tablet-only, touch, widescreen, widescreen-only.
     * @return Show
     */
    public function isInlineBlockResponsive(string $class = ''): static
    {
        $this->el->class('is-inline-block-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: desktop, desktop-only, fullhd, mobile, tablet,
     *     tablet-only, touch, widescreen, widescreen-only.
     * @return Show
     */
    public function isInlineFlexResponsive(string $class = ''): static
    {
        $this->el->class('is-inline-flex-' . $class);
        return $this;
    }

    /**
     * @param string $class One of: desktop, desktop-only, fullhd, mobile, tablet,
     *     tablet-only, touch, widescreen, widescreen-only.
     * @return Show
     */
    public function isInlineResponsive(string $class = ''): static
    {
        $this->el->class('is-inline-' . $class);
        return $this;
    }
}
