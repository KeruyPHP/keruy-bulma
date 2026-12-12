<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this isNarrow()
 */
class Column extends Element
{
    public function narrow(): ColumnNarrow
    {
        return new ColumnNarrow($this->el);
    }

    public function offset(): ColumnOffset
    {
        return new ColumnOffset($this->el);
    }

    public function proportions(): ColumnProportions
    {
        return new ColumnProportions($this->el);
    }

    public function responsiveness(): ColumnResponsiveness
    {
        return new ColumnResponsiveness($this->el);
    }

    public function sizes(): ColumnSizes
    {
        return new ColumnSizes($this->el);
    }

    public function span(): ColumnSpan
    {
        return new ColumnSpan($this->el);
    }
}
