<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this fileCta()
 * @method $this fileIcon()
 * @method $this fileInput()
 * @method $this fileLabel()
 * @method $this fileName()
 */
class Files extends Element
{
    public function file(): File
    {
        $this->el->class('file');
        return new File($this->el);
    }
}
