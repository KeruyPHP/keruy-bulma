<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

class Figure extends Element
{
    public function fixedSquareImages(): ImagesFixedSquare
    {
        return new ImagesFixedSquare($this->el);
    }

    public function responsiveRatiosImages(): ImagesResponsiveRatios
    {
        return new ImagesResponsiveRatios($this->el);
    }
}
