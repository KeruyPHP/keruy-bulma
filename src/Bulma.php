<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyBulma;

use KeruyPHP\KeruyBulma\Elements\Breadcrumb;
use KeruyPHP\KeruyBulma\Elements\Button;
use KeruyPHP\KeruyBulma\Elements\Buttons;
use KeruyPHP\KeruyBulma\Elements\Cards;
use KeruyPHP\KeruyBulma\Elements\Cell;
use KeruyPHP\KeruyBulma\Elements\Column;
use KeruyPHP\KeruyBulma\Elements\Columns;
use KeruyPHP\KeruyBulma\Elements\Container;
use KeruyPHP\KeruyBulma\Elements\Content;
use KeruyPHP\KeruyBulma\Elements\Control;
use KeruyPHP\KeruyBulma\Elements\Delete;
use KeruyPHP\KeruyBulma\Elements\DomElement;
use KeruyPHP\KeruyBulma\Elements\Dropdowns;
use KeruyPHP\KeruyBulma\Elements\FaFamilies;
use KeruyPHP\KeruyBulma\Elements\Fields;
use KeruyPHP\KeruyBulma\Elements\Figure;
use KeruyPHP\KeruyBulma\Elements\Files;
use KeruyPHP\KeruyBulma\Elements\FixedGrid;
use KeruyPHP\KeruyBulma\Elements\Grid;
use KeruyPHP\KeruyBulma\Elements\Help;
use KeruyPHP\KeruyBulma\Elements\Helpers\Helpers;
use KeruyPHP\KeruyBulma\Elements\Heros;
use KeruyPHP\KeruyBulma\Elements\Icon;
use KeruyPHP\KeruyBulma\Elements\Input;
use KeruyPHP\KeruyBulma\Elements\Levels;
use KeruyPHP\KeruyBulma\Elements\MdiIcon;
use KeruyPHP\KeruyBulma\Elements\Medias;
use KeruyPHP\KeruyBulma\Elements\Menus;
use KeruyPHP\KeruyBulma\Elements\Messages;
use KeruyPHP\KeruyBulma\Elements\Modals;
use KeruyPHP\KeruyBulma\Elements\Navbars;
use KeruyPHP\KeruyBulma\Elements\Notification;
use KeruyPHP\KeruyBulma\Elements\Paginations;
use KeruyPHP\KeruyBulma\Elements\Panels;
use KeruyPHP\KeruyBulma\Elements\Progress;
use KeruyPHP\KeruyBulma\Elements\Section;
use KeruyPHP\KeruyBulma\Elements\Select;
use KeruyPHP\KeruyBulma\Elements\Subtitle;
use KeruyPHP\KeruyBulma\Elements\Table;
use KeruyPHP\KeruyBulma\Elements\Tabler;
use KeruyPHP\KeruyBulma\Elements\Tabs;
use KeruyPHP\KeruyBulma\Elements\Tag;
use KeruyPHP\KeruyBulma\Elements\Tags;
use KeruyPHP\KeruyBulma\Elements\Textarea;
use KeruyPHP\KeruyBulma\Elements\Title;
use KeruyPHP\KeruyHtml\HtmlElement;

readonly class Bulma
{
    public function __construct(private HtmlElement $el)
    {
    }

    public function block(): static
    {
        $this->el->class('block');
        return $this;
    }

    public function box(): static
    {
        $this->el->class('box');
        return $this;
    }

    public function breadcrumb(): Breadcrumb
    {
        $this->el->class('breadcrumb');
        return new Breadcrumb($this->el);
    }

    public function button(): Button
    {
        $this->el->class('button');
        return new Button($this->el);
    }

    public function buttons(): Buttons
    {
        $this->el->class('buttons');
        return new Buttons($this->el);
    }

    public function cards(): Cards
    {
        return new Cards($this->el);
    }

    public function cell(): Cell
    {
        $this->el->class('cell');
        return new Cell($this->el);
    }

    public function checkbox(): static
    {
        $this->el->class('checkbox');
        return $this;
    }

    public function checkboxes(): static
    {
        $this->el->class('checkboxes');
        return $this;
    }

    public function column(): Column
    {
        $this->el->class('column');
        return new Column($this->el);
    }

    public function columns(): Columns
    {
        $this->el->class('columns');
        return new Columns($this->el);
    }

    public function container(): Container
    {
        $this->el->class('container');
        return new Container($this->el);
    }

    public function content(): Content
    {
        $this->el->class('content');
        return new Content($this->el);
    }

    public function control(): Control
    {
        $this->el->class('control');
        return new Control($this->el);
    }

    public function delete(): Delete
    {
        $this->el->class('delete');
        return new Delete($this->el);
    }

    public function domElement(): DomElement
    {
        return new DomElement($this->el);
    }

    public function dropdowns(): Dropdowns
    {
        return new Dropdowns($this->el);
    }

    public function fa(): FaFamilies
    {
        return new FaFamilies($this->el);
    }

    public function fields(): Fields
    {
        return new Fields($this->el);
    }

    public function figure(): Figure
    {
        $this->el->class('image');
        return new Figure($this->el);
    }

    public function files(): Files
    {
        return new Files($this->el);
    }

    public function fixedGrid(): FixedGrid
    {
        $this->el->class('fixed-grid');
        return new FixedGrid($this->el);
    }

    public function footer(): static
    {
        $this->el->class('footer');
        return $this;
    }

    public function grid(): Grid
    {
        $this->el->class('grid');
        return new Grid($this->el);
    }

    public function help(): Help
    {
        $this->el->class('help');
        return new Help($this->el);
    }

    public function helpers(): Helpers
    {
        return new Helpers($this->el);
    }

    public function heros(): Heros
    {
        return new Heros($this->el);
    }

    public function icon(): Icon
    {
        $this->el->class('icon');
        return new Icon($this->el);
    }

    public function iconText(): static
    {
        $this->el->class('icon-text');
        return $this;
    }

    public function input(): Input
    {
        $this->el->class('input');
        return new Input($this->el);
    }

    public function label(): static
    {
        $this->el->class('label');
        return $this;
    }

    public function levels(): Levels
    {
        return new Levels($this->el);
    }

    public function mdi(): MdiIcon
    {
        $this->el->class('mdi');
        return new MdiIcon($this->el);
    }

    public function medias(): Medias
    {
        return new Medias($this->el);
    }

    public function menus(): Menus
    {
        return new Menus($this->el);
    }

    public function messages(): Messages
    {
        return new Messages($this->el);
    }

    public function modals(): Modals
    {
        return new Modals($this->el);
    }

    public function navbars(): Navbars
    {
        return new Navbars($this->el);
    }

    public function notification(): Notification
    {
        $this->el->class('notification');
        return new Notification($this->el);
    }

    public function paginations(): Paginations
    {
        return new Paginations($this->el);
    }

    public function panels(): Panels
    {
        return new Panels($this->el);
    }

    public function progress(): Progress
    {
        $this->el->class('progress');
        return new Progress($this->el);
    }

    public function radio(): static
    {
        $this->el->class('radio');
        return $this;
    }

    public function radios(): static
    {
        $this->el->class('radios');
        return $this;
    }

    public function section(): Section
    {
        $this->el->class('section');
        return new Section($this->el);
    }

    public function select(): Select
    {
        $this->el->class('select');
        return new Select($this->el);
    }

    public function subtitle(): Subtitle
    {
        $this->el->class('subtitle');
        return new Subtitle($this->el);
    }

    public function table(): Table
    {
        $this->el->class('table');
        return new Table($this->el);
    }

    public function tableContainer(): static
    {
        $this->el->class('table-container');
        return $this;
    }

    public function tabler(): Tabler
    {
        $this->el->class('ti');
        return new Tabler($this->el);
    }

    public function tabs(): Tabs
    {
        $this->el->class('tabs');
        return new Tabs($this->el);
    }

    public function tag(): Tag
    {
        $this->el->class('tag');
        return new Tag($this->el);
    }

    public function tags(): Tags
    {
        $this->el->class('tags');
        return new Tags($this->el);
    }

    public function textarea(): Textarea
    {
        $this->el->class('textarea');
        return new Textarea($this->el);
    }

    public function title(): Title
    {
        $this->el->class('title');
        return new Title($this->el);
    }
}
