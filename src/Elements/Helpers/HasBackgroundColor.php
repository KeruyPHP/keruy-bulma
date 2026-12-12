<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements\Helpers;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this hasBackgroundBlackBis()
 * @method $this hasBackgroundBlackTer()
 * @method $this hasBackgroundGreyDarker()
 * @method $this hasBackgroundGreyDark()
 * @method $this hasBackgroundGrey()
 * @method $this hasBackgroundGreyLight()
 * @method $this hasBackgroundGreyLighter()
 * @method $this hasBackgroundWhiteTer()
 * @method $this hasBackgroundWhiteBis()
 *
 * @method $this hasBackgroundCurrent()
 * @method $this hasBackgroundInherit()
 */
class HasBackgroundColor extends Element
{
    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasBackgroundColor
     */
    public function hasBackgroundBlack(string $shade = ''): static
    {
        return $this->appendHasBackgroundColor('black', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasBackgroundColor
     */
    public function hasBackgroundDanger(string $shade = ''): static
    {
        return $this->appendHasBackgroundColor('danger', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasBackgroundColor
     */
    public function hasBackgroundDark(string $shade = ''): static
    {
        return $this->appendHasBackgroundColor('dark', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasBackgroundColor
     */
    public function hasBackgroundInfo(string $shade = ''): static
    {
        return $this->appendHasBackgroundColor('info', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasBackgroundColor
     */
    public function hasBackgroundLight(string $shade = ''): static
    {
        return $this->appendHasBackgroundColor('light', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasBackgroundColor
     */
    public function hasBackgroundLink(string $shade = ''): static
    {
        return $this->appendHasBackgroundColor('link', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasBackgroundColor
     */
    public function hasBackgroundPrimary(string $shade = ''): static
    {
        return $this->appendHasBackgroundColor('primary', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasBackgroundColor
     */
    public function hasBackgroundSuccess(string $shade = ''): static
    {
        return $this->appendHasBackgroundColor('success', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasBackgroundColor
     */
    public function hasBackgroundText(string $shade = ''): static
    {
        return $this->appendHasBackgroundColor('text', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasBackgroundColor
     */
    public function hasBackgroundWarning(string $shade = ''): static
    {
        return $this->appendHasBackgroundColor('warning', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasBackgroundColor
     */
    public function hasBackgroundWhite(string $shade = ''): static
    {
        return $this->appendHasBackgroundColor('white', $shade);
    }

    private function appendHasBackgroundColor(string $color, string $shade = ''): static
    {
        $suffix = $shade !== '' ? '-' . ltrim($shade, '-') : '';
        $this->el->class('has-background-' . $color . $suffix);
        return $this;
    }
}
