<?php

namespace KeruyPHP\KeruyBulma;

use KeruyPHP\KeruyHtml\HtmlElement;

class Element
{
    public function __construct(protected readonly HtmlElement $el)
    {
    }

    public function __call(string $method, array $args): static
    {
        $class = $this->snakeToKebab($this->camelToKebab($method));
        $this->el->class($class);
        return $this;
    }

    public function end(): HtmlElement
    {
        return $this->el;
    }

    protected function camelToKebab(string $input): string
    {
        return preg_replace('/(?<!^)[A-Z]/', '-$0', $input);
    }

    protected function snakeToKebab(string $input): string
    {
        return strtolower(str_replace('_', '-', $input));
    }
}
