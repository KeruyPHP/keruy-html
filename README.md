# KeruyHtml

Simple fluent PHP DSL for building HTML.

## Installation

```bash
composer require keruyphp/keruy-html
```

## Quick start

```php
<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use KeruyPHP\KeruyHtml\Html;

echo Html::div(['class' => 'box'], 'Hello world');
```

## Passing content

You can build children in a few different ways.

### 1. As an array

> The first array argument is treated as attributes. Pass an empty attribute array if you want to send children as an array.

```php
echo Html::ul([], [
	Html::li('One'),
	Html::li('Two'),
	Html::li('Three'),
]);
```

### 2. With a closure

```php
echo Html::ul(function () {
	Html::li('One');
	Html::li('Two');
	Html::li('Three');
});
```

### 3. As trailing arguments

```php
echo Html::ul(
	Html::li('One'),
	Html::li('Two'),
	Html::li('Three'),
);
```

### `HtmlFragment`

`HtmlFragment` groups several children into a single `HtmlNode` and renders them without a wrapper tag. You can render it directly or append it to an element. A content callback builds the fragment in its own context.

```php
use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyHtml\HtmlFragment;

$status = new HtmlFragment(static function (): void {
    Html::strong('Status');
    Html::span(' ready');
});

echo $status; // <strong>Status</strong><span> ready</span>
```

## Output styles

You can render the same structure using an array or a closure.

### Array-based output

```php
echo Html::div(['class' => 'card'], [
	Html::h2('Title'),
	Html::p('Text from array children.'),
]);
```

### Closure-based output

```php
echo Html::div(function () {
	Html::h2('Title');
	Html::p('Text from closure children.');
});
```

## Core methods

### `append()`

`append()` is the universal child API. It accepts strings, nodes, arrays, generators and closures.

String values are treated as text and escaped automatically.

> In an active HTML context, `Html::strong('world')` attaches to the current element as soon as PHP evaluates the argument. Passing the same node to `append()` leaves it in its existing position. Wrap the factory call in a closure to create the node at the desired position among the other arguments.

```php
echo Html::div(function (\KeruyPHP\KeruyHtml\Tags\Tag $div) {
	$div->append(
		'Hello ',
		static fn() => Html::strong('world'),
		'!',
	);
});
```

### `element()`

`element($tag, $attributes = [], ...$children)` creates and attaches a child tag. It returns the new element so you can add attributes or nest more tags. Pass `[]` as the second argument when you have children but no attributes.

```php
$nav = Html::div(['class' => 'nav']);
$link = $nav->element('a', ['href' => '/profile'], 'Profile ');
$link->element('strong', [], 'New');

echo $nav;
```

Calling `element()` on a void element such as `img` throws `LogicException`.

See [Migrating to 2.0.0](#migrating-to-200) for changes to direct construction inside content callbacks.

PHP evaluates arguments before calling the outer factory. To build an argument-based subtree inside a content callback, build it under `HtmlContext::isolated()` and return or append the result.

### `text()`

`text()` is the explicit text helper. It is a semantic alias for appending escaped string content.

```php
echo Html::p(function (\KeruyPHP\KeruyHtml\Tags\Tag $p) {
	$p->text('Price: ', '100 UAH');
});
```

### `raw()`

`raw()` appends trusted HTML fragments without escaping.

```php
echo Html::div(function (\KeruyPHP\KeruyHtml\Tags\Tag $div) {
	$div->raw('<strong>Trusted HTML</strong>');
});
```

Use `raw()` only for HTML you already trust.

## Setting attributes and classes

You can add attributes and classes in three common ways.

### 1. In the attribute array

```php
echo Html::div([
	'class' => 'box',
	'id' => 'main',
], 'Hello');
```

### 2. Inside a closure

```php
echo Html::div(function (\KeruyPHP\KeruyHtml\Tags\Tag $div) {
	$div->class('box');
	$div->prop('id', 'main');

	Html::span('Hello');
});
```

### 3. At the end of the chain

```php
echo Html::div('Hello')
	->class('box')
	->prop('id', 'main');
```

### `class()`

The `class()` method is the main shortcut for CSS classes.

```php
echo Html::div('Hello')
	->class('box')
	->class('has-background-light');
```

### `prop()`

Use `prop()` for any attribute.

```php
echo Html::a('Profile')
	->prop('href', '/profile')
	->prop('target', '_blank');
```

You can also combine it with regular attribute arrays:

```php
echo Html::input(['type' => 'text'])
	->prop('name', 'email')
	->prop('placeholder', 'Email');
```

## Pretty output

Call `pretty()` if you want formatted HTML instead of minified output.

```php
echo Html::div(['class' => 'card'], function () {
	Html::h2('Title');
	Html::p('Formatted output example.');
})->pretty();
```

## Migrating to 2.0.0

In 1.x, constructing an `HtmlElement` or a subclass with `new` inside a content callback automatically added it to the active parent. In 2.0, the constructor creates a detached node. A standalone `new Tag('span')` inside a callback now leaves that child out of the rendered HTML. `Html` factories continue to attach their results after successful construction.

Return the node when it is the callback's only result.

```php
use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyHtml\Tags\Tag;

echo Html::div(static fn () => (new Tag('span'))->text('Status'));
```

Use the corresponding `Html` factory for a standard tag. It attaches the tag in place and preserves the order of children.

```php
echo Html::div(static function (): void {
    Html::span('Status');
    Html::strong('Ready');
});
```

If you need direct construction, call `append()` at the original construction site to preserve the same order. A node returned at the end of the callback is added after any children that the callback already attached.

```php
echo Html::div(static function (Tag $div): void {
    $div->append((new Tag('span'))->text('Status'));
    Html::strong('Ready');
});
```

## Notes

- Strings are escaped automatically.
- Use `HtmlElement::raw()` or `HtmlUtil::raw()` if you need raw HTML.
- Use `HtmlElement::text()` or `HtmlUtil::text()` if you want explicit escaped text.

## License

KeruyHtml is licensed under the [MIT License](LICENSE).
