<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this card()
 * @method $this cardContent()
 * @method $this cardFooter()
 * @method $this cardFooterItem()
 * @method $this cardHeader()
 * @method $this cardHeaderIcon()
 * @method $this cardImage()
 */
class Cards extends Element
{
    public function cardHeaderTitle(): CardHeaderTitle
    {
        $this->el->class('card-header-title');
        return new CardHeaderTitle($this->el);
    }
}
