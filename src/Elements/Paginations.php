<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma\Elements;

use KeruyPHP\KeruyBulma\Element;

/**
 * @method $this paginationList()
 * @method $this paginationEllipsis()
 */
class Paginations extends Element
{
    public function pagination(): Pagination
    {
        $this->el->class('pagination');
        return new Pagination($this->el);
    }

    public function paginationLink(): PaginationLink
    {
        $this->el->class('pagination-link');
        return new PaginationLink($this->el);
    }

    public function paginationNext(): PaginationNext
    {
        $this->el->class('pagination-next');
        return new PaginationNext($this->el);
    }

    public function paginationPrevious(): PaginationPrevious
    {
        $this->el->class('pagination-previous');
        return new PaginationPrevious($this->el);
    }
}
