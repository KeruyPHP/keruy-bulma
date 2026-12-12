<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this modal()
 * @method $this modalBackground()
 * @method $this modalContent()
 */
class Modals extends Element
{
    public function modalCards(): ModalCards
    {
        return new ModalCards($this->el);
    }

    public function modalClose(): ModalClose
    {
        $this->el->class('modal-close');
        return new ModalClose($this->el);
    }
}
