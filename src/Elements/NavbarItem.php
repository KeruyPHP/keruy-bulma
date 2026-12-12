<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\HasDropdown;
use KeruyPHP\KeruyBulma\Elements\Classes\HasDropdownUp;
use KeruyPHP\KeruyBulma\Elements\Classes\IsActive;
use KeruyPHP\KeruyBulma\Elements\Classes\IsExpanded;
use KeruyPHP\KeruyBulma\Elements\Classes\IsHoverable;
use KeruyPHP\KeruyBulma\Elements\Classes\IsSelected;
use KeruyPHP\KeruyBulma\Elements\Classes\IsTab;

class NavbarItem extends Element
{
    use IsActive;
    use IsSelected;
    use IsExpanded;
    use IsHoverable;
    use IsTab;
    use HasDropdown;
    use HasDropdownUp;
}
