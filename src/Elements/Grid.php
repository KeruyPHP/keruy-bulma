<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

class Grid extends Element
{
    public function colMin(): GridColMin
    {
        return new GridColMin($this->el);
    }

    public function columnGap(): GridColumnGap
    {
        return new GridColumnGap($this->el);
    }

    public function gap(): GridGap
    {
        return new GridGap($this->el);
    }

    public function rowGap(): GridRowGap
    {
        return new GridRowGap($this->el);
    }
}
