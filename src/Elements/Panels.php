<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this panelHeading()
 * @method $this panelTabs()
 * @method $this panelIcon()
 */
class Panels extends Element
{
    public function panel(): Panel
    {
        $this->el->class('panel');
        return new Panel($this->el);
    }

    public function panelBlock(): PanelBlock
    {
        $this->el->class('panel-block');
        return new PanelBlock($this->el);
    }
}
