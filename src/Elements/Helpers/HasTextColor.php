<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements\Helpers;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this hasTextBlackBis()
 * @method $this hasTextBlackTer()
 * @method $this hasTextGreyDarker()
 * @method $this hasTextGreyDark()
 * @method $this hasTextGrey()
 * @method $this hasTextGreyLight()
 * @method $this hasTextGreyLighter()
 * @method $this hasTextWhiteTer()
 * @method $this hasTextWhiteBis()
 *
 * @method $this hasTextCurrent()
 * @method $this hasTextInherit()
 */
class HasTextColor extends Element
{
    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasTextColor
     */
    public function hasTextBlack(string $shade = ''): static
    {
        return $this->appendHasTextColor('black', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasTextColor
     */
    public function hasTextDanger(string $shade = ''): static
    {
        return $this->appendHasTextColor('danger', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasTextColor
     */
    public function hasTextDark(string $shade = ''): static
    {
        return $this->appendHasTextColor('dark', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasTextColor
     */
    public function hasTextInfo(string $shade = ''): static
    {
        return $this->appendHasTextColor('info', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasTextColor
     */
    public function hasTextLight(string $shade = ''): static
    {
        return $this->appendHasTextColor('light', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasTextColor
     */
    public function hasTextLink(string $shade = ''): static
    {
        return $this->appendHasTextColor('link', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasTextColor
     */
    public function hasTextPrimary(string $shade = ''): static
    {
        return $this->appendHasTextColor('primary', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasTextColor
     */
    public function hasTextSuccess(string $shade = ''): static
    {
        return $this->appendHasTextColor('success', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasTextColor
     */
    public function hasTextText(string $shade = ''): static
    {
        return $this->appendHasTextColor('text', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix.
     * @return HasTextColor
     */
    public function hasTextWarning(string $shade = ''): static
    {
        return $this->appendHasTextColor('warning', $shade);
    }

    /**
     * @param string $shade One of: invert, on-scheme, light, light-invert, dark, dark-invert,
     *     soft, soft-invert, bold, bold-invert, or 00-100 with an optional -invert suffix in steps of 5.
     * @return HasTextColor
     */
    public function hasTextWhite(string $shade = ''): static
    {
        return $this->appendHasTextColor('white', $shade);
    }

    private function appendHasTextColor(string $color, string $shade = ''): static
    {
        $suffix = $shade !== '' ? '-' . ltrim($shade, '-') : '';
        $this->el->class('has-text-' . $color . $suffix);
        return $this;
    }
}
