# KeruyBulma

Simple fluent PHP DSL for applying Bulma classes to `keruy-html` elements.

## Version 2.0.0

KeruyBulma 2.0.0 changes the license from GPL-3.0 to [MIT](LICENSE) and requires PHP 8.3 or later and KeruyHtml 2.x.

If you import traits directly from `KeruyPHP\KeruyBulma\Elements\Classes`, update their names to PascalCase (for example, `isRounded` becomes `IsRounded`).

## Installation

```bash
composer require "keruyphp/keruy-bulma:^2.0"
```

## Minimal setup

```php
<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use KeruyPHP\KeruyBulma\Bulma;
use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyHtml\HtmlElement;

HtmlElement::extend('bulma', fn(HtmlElement $el) => new Bulma($el));

echo Html::button('Save')
	->bulma()->button()->isPrimary()->isRounded();
```

## Main Bulma elements

Start with a normal `keruy-html` element, then call `bulma()`.

### Title

```php
echo Html::h1('Dashboard')
	->bulma()->title()->is_1();
```

### Button

```php
echo Html::button('Save')
	->bulma()->button()->isPrimary()->isRounded();
```

### Notification

```php
echo Html::div('Profile updated')
	->bulma()->notification()->isSuccess();
```

### Columns

```php
echo Html::div(function () {
	Html::div('Left column')->bulma()->column();
	Html::div('Right column')->bulma()->column();
}));
```

### Input

```php
echo Html::input(['type' => 'text'])
	->bulma()->input()->isRounded();
```

### Tag

```php
echo Html::span('New')
	->bulma()->tag()->isInfo()->isRounded();
```

## Helpers

Bulma helpers are available through `helpers()`.

```php
echo Html::span('Info text')
	->bulma()->helpers()->textColor()->hasTextInfo();
```

## Returning to `HtmlElement`

Bulma methods return helper objects. Call `end()` to get the original `HtmlElement` back.

```php
echo Html::button('Open')
	->bulma()->button()->isPrimary()->end()
	->prop('type', 'button')
	->class('custom-button');
```

## Notes

- `keruy-bulma` works on top of `keruy-html`.
- You can still use normal `HtmlElement` methods like `class()`, `prop()`, `attrs()` and `pretty()`.
- Many Bulma modifier methods are virtual and are converted from camelCase to kebab-case classes automatically.
