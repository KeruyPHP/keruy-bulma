<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

class ColumnResponsiveness extends Element
{
    /**
     * @param string $size One of: 1-12, four-fifths, full, half, one-fifth, one-quarter,
     *     one-third, three-fifths, three-quarters, two-fifths, two-thirds.
     * @param bool $offset
     * @return ColumnResponsiveness
     */
    public function isDesktop(string $size, bool $offset = false): ColumnResponsiveness
    {
        $this->el->class('is-' . ($offset ? 'offset-' : '') . $size . '-desktop');
        return $this;
    }

    /**
     * @param string $size One of: 1-12, four-fifths, full, half, one-fifth, one-quarter,
     *     one-third, three-fifths, three-quarters, two-fifths, two-thirds.
     * @param bool $offset
     * @return ColumnResponsiveness
     */
    public function isFullhd(string $size, bool $offset = false): ColumnResponsiveness
    {
        $this->el->class('is-' . ($offset ? 'offset-' : '') . $size . '-fullhd');
        return $this;
    }

    /**
     * @param string $size One of: 1-12, four-fifths, full, half, one-fifth, one-quarter,
     *     one-third, three-fifths, three-quarters, two-fifths, two-thirds.
     * @param bool $offset
     * @return ColumnResponsiveness
     */
    public function isMobile(string $size, bool $offset = false): ColumnResponsiveness
    {
        $this->el->class('is-' . ($offset ? 'offset-' : '') . $size . '-mobile');
        return $this;
    }

    /**
     * @param string $size One of: 1-12, four-fifths, full, half, one-fifth, one-quarter,
     *     one-third, three-fifths, three-quarters, two-fifths, two-thirds.
     * @param bool $offset
     * @return ColumnResponsiveness
     */
    public function isTablet(string $size, bool $offset = false): ColumnResponsiveness
    {
        $this->el->class('is-' . ($offset ? 'offset-' : '') . $size . '-tablet');
        return $this;
    }

    /**
     * @param string $size One of: 1-12, four-fifths, full, half, one-fifth, one-quarter,
     *     one-third, three-fifths, three-quarters, two-fifths, two-thirds.
     * @param bool $offset
     * @return ColumnResponsiveness
     */
    public function isTouch(string $size, bool $offset = false): ColumnResponsiveness
    {
        $this->el->class('is-' . ($offset ? 'offset-' : '') . $size . '-touch');
        return $this;
    }

    /**
     * @param string $size One of: 1-12, four-fifths, full, half, one-fifth, one-quarter,
     *     one-third, three-fifths, three-quarters, two-fifths, two-thirds.
     * @param bool $offset
     * @return ColumnResponsiveness
     */
    public function isWidescreen(string $size, bool $offset = false): ColumnResponsiveness
    {
        $this->el->class('is-' . ($offset ? 'offset-' : '') . $size . '-widescreen');
        return $this;
    }
}
