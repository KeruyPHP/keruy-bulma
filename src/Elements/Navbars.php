<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this navbarBrand()
 * @method $this navbarDivider()
 * @method $this navbarEnd()
 * @method $this navbarStart()
 */
class Navbars extends Element
{
    public function navbar(): Navbar
    {
        $this->el->class('navbar');
        return new Navbar($this->el);
    }

    public function navbarBurger(): NavbarBurger
    {
        $this->el->class('navbar-burger');
        return new NavbarBurger($this->el);
    }

    public function navbarDropdown(): NavbarDropdown
    {
        $this->el->class('navbar-dropdown');
        return new NavbarDropdown($this->el);
    }

    public function navbarItem(): NavbarItem
    {
        $this->el->class('navbar-item');
        return new NavbarItem($this->el);
    }

    public function navbarLink(): NavbarLink
    {
        $this->el->class('navbar-link');
        return new NavbarLink($this->el);
    }

    public function navbarMenu(): NavbarMenu
    {
        $this->el->class('navbar-menu');
        return new NavbarMenu($this->el);
    }
}
