<?php

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;
use KeruyPHP\KeruyBulma\Elements\Classes\Fa;

/**
 * @method $this fa_rotate_90()
 * @method $this fa_rotate_180()
 * @method $this fa_rotate_270()
 * @method $this fa_flip_horizontal()
 * @method $this fa_flip_vertical()
 * @method $this fa_flip_both()
 * @method $this fa_rotate_by()
 */
class FaTransform extends Element
{
    use Fa;
}
