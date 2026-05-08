<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\hasDropdown;
use KeruyPHP\KeruyBulma\Elements\Classes\hasDropdownUp;
use KeruyPHP\KeruyBulma\Elements\Classes\isActive;
use KeruyPHP\KeruyBulma\Elements\Classes\isExpanded;
use KeruyPHP\KeruyBulma\Elements\Classes\isHoverable;
use KeruyPHP\KeruyBulma\Elements\Classes\isSelected;
use KeruyPHP\KeruyBulma\Elements\Classes\isTab;

class NavbarItem extends Element
{
    use isActive;
    use isSelected;
    use isExpanded;
    use isHoverable;
    use isTab;
    use hasDropdown;
    use hasDropdownUp;
}