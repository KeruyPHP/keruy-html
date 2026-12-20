<?php

declare(strict_types=1);

use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyHtml\HtmlContext;
use KeruyPHP\KeruyHtml\HtmlFragment;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyHtml\HtmlUtil;
use KeruyPHP\KeruyHtml\Tags\Tag;

spl_autoload_register(static function (string $class): void {
    $prefix = 'KeruyPHP\\KeruyHtml\\';
    if (str_starts_with($class, $prefix)) {
        require __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    }
});

function expectSame(mixed $expected, mixed $actual, string $scenario): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($scenario . PHP_EOL . 'Expected ' . var_export($expected, true)
            . PHP_EOL . 'Got ' . var_export($actual, true));
    }
}

function expectException(string $expected, callable $run): void
{
    try {
        $run();
    } catch (Throwable $error) {
        if ($error instanceof $expected) {
            return;
        }
        throw $error;
    }
    throw new RuntimeException("Expected $expected");
}

final class FailingTag extends Tag
{
    public function __construct(string $tag)
    {
        expectSame(null, HtmlContext::current(), 'Registered tag constructor runs in isolation');
        parent::__construct($tag);
        HtmlContext::push($this);
        throw new DomainException('Failed in registered tag constructor');
    }
}

Html::registerTag('failing-tag', FailingTag::class);
$fail = static fn() => throw new DomainException('Failed to build child');
$tree = Html::div(static function (Tag $parent) use ($fail): void {
    Html::b('first');
    expectException(DomainException::class, static fn() => Html::tag('failing-tag', []));
    expectSame($parent, HtmlContext::current(), 'Factory restores parent after a constructor exception');
    expectException(DomainException::class, static fn() => Html::span($fail));
    expectSame($parent, HtmlContext::current(), 'Factory restores parent after exception');
    expectException(DomainException::class, static fn() => $parent->element('i', [], $fail));
    expectSame($parent, HtmlContext::current(), 'element() restores parent after exception');
    $brokenGenerator = static function () use ($fail): Generator {
        yield Html::b('discarded');
        $fail();
    };
    expectException(DomainException::class, static fn() => Html::section($brokenGenerator()));
    expectSame($parent, HtmlContext::current(), 'Generator restores parent after exception');
    $parent->element('p', ['class' => 'body'], static function (): Generator {
        yield Html::b('a');
        yield 'b';
        yield static fn() => Html::i('c');
    });
    Html::u('last');
});
expectSame('<div><b>first</b><p class="body"><b>a</b>b<i>c</i></p><u>last</u></div>', (string)$tree,
    'Construction is atomic and a returned or yielded element is attached only once');
expectSame(null, HtmlContext::current(), 'No context leaks after rendering the root');

$outer = new Tag('div');
HtmlContext::push($outer);
try {
    expectException(DomainException::class, static fn() => HtmlContext::scope(new Tag('main'), static function () use ($fail): void {
        HtmlContext::push(new Tag('span'));
        $fail();
    }));
    expectSame($outer, HtmlContext::current(), 'scope() restores context after an unmatched push and an exception');

    $result = HtmlContext::scope(new Tag('main'), static function (): string {
        HtmlContext::pop();
        HtmlContext::pop();
        return 'result';
    });
    expectSame('result', $result, 'scope() preserves the callback result');
    expectSame($outer, HtmlContext::current(), 'scope() restores a parent popped by the callback');
} finally {
    HtmlContext::pop();
}

$tree = Html::div(static function (): Tag {
    new Tag('i');
    return (new Tag('b'))->text('added explicitly');
});
expectSame('<div><b>added explicitly</b></div>', (string)$tree, 'Direct construction is detached');
$tree = Html::div(static fn() => HtmlContext::isolated(static fn() => Html::p(Html::span('x'))));
expectSame('<div><p><span>x</span></p></div>', (string)$tree, 'Isolate an eager subtree');
expectSame('<img alt="x">', (string)Html::img(static fn(Tag $tag) => $tag->alt('x')),
    'A void element still runs its attribute callback');
expectException(LogicException::class, static fn() => Html::img()->element('span'));
$child = $tree->element('u');
expectException(LogicException::class, static fn() => $child->append($tree));

$shared = Html::span(Html::b('x'));
$formatted = Html::div($shared)->pretty('  ');
expectSame("<div>\n  <span>\n    <b>x</b>" . PHP_EOL . '  </span>' . PHP_EOL . '</div>' . PHP_EOL,
    (string)$formatted, 'Formatting still indents element-only children');
expectSame('<span><b>x</b></span>', (string)$shared, 'Formatting leaves shared elements alone');
$shared->pretty('--');
$before = (string)$shared;
(string)$formatted;
expectSame($before, (string)$shared, 'A parent does not overwrite a child’s own indent');
expectSame('<p>a <span><b>x</b></span> z</p>' . PHP_EOL,
    (string)Html::p('a ', $shared, ' z')->pretty(), 'Mixed content stays compact');
$attributeCalls = 0;
$node = Html::div(Html::span('a'))->prop('title', static function (string $name, Tag $node) use (&$attributeCalls): string {
    $attributeCalls++;
    $node->text('b');

    return 'title';
})->pretty();
expectSame('<div title="title"><span>a</span>b</div>' . PHP_EOL, (string)$node,
    'Pretty formatting handles text added by an attribute callback');
expectSame(1, $attributeCalls, 'Compact fallback does not reevaluate attribute callbacks');
foreach (['pre', 'textarea', 'script', 'style'] as $tag) {
    $node = Html::tag($tag, ["a\n", ' b']);
    $compact = (string)$node;
    expectSame($compact . PHP_EOL, (string)$node->pretty(), "$tag preserves content whitespace");
}

$input = Html::input(['required', 'data-marker', 'class' => ['a']])->class('b')
    ->aria('hidden', false)->data('active', true)->data('flags', ['enabled' => false])
    ->prop('ARIA-EXPANDED', static fn() => true)->prop('disabled', false);
expectSame('<input required data-marker="" class="a b" aria-hidden="false" data-active="true"'
    . ' data-flags="{&quot;enabled&quot;:false}" ARIA-EXPANDED="true">', (string)$input,
    'Boolean values, presence markers and structured data serialize as intended');
$input->prop('class', 'c');
expectSame(true, str_contains((string)$input, 'class="c"'), 'prop() replaces rather than merges');
expectException(InvalidArgumentException::class, static fn() => (string)Html::div()->prop('bad name', true));
expectException(InvalidArgumentException::class, static fn() => (string)Html::div(['bad=name']));
expectSame('<div x-bind:class="x" @click="run"></div>',
    (string)Html::div(['x-bind:class' => 'x', '@click' => 'run']), 'Framework attribute names are accepted');
expectSame("a\u{FFFD}b", HtmlUtil::escape("a\xFFb"), 'Invalid UTF-8 is replaced');

$calls = 0;
$group = static function () use (&$calls): void {
    $calls++;
    Html::span('A');
    Html::fragment(static fn() => Html::strong('B'));
};
$tree = Html::div(static function (Tag $parent) use ($group, $fail): void {
    Html::fragment($group);
    expectException(DomainException::class, static fn() => Html::fragment(static function () use ($fail): void {
        Html::span('discarded');
        $fail();
    }));
    expectSame($parent, HtmlContext::current(), 'Failed fragment restores its parent');
    new HtmlFragment('detached');
    Html::em('C');
});
$markup = '<div><span>A</span><strong>B</strong><em>C</em></div>';
expectSame($markup, (string)$tree, 'Nested groups mount in order without wrappers');
expectSame($markup . PHP_EOL, (string)$tree->pretty(), 'Pretty keeps inline fragments compact');
expectSame(1, $calls, 'Rendering does not rebuild fragments');
expectSame('<div>A</div>', (string)Html::div(static fn() => Html::fragment('A')), 'Returned fragment mounts once');
expectSame('<fragment>A</fragment>', (string)Html::tag('fragment', ['A']), 'Literal fragment tag');
$leaf = Html::span();
$fragment = Html::fragment(new HtmlFragment($leaf));
expectSame(true, $fragment instanceof HtmlFragment, 'Standalone factory returns a fragment');
expectException(LogicException::class, static fn() => $leaf->append($fragment));
expectSame(null, HtmlContext::current(), 'Fragment leaves no active parent');

enum ExampleText
{
    case SAVE;
}

$custom = new class implements Stringable {
    public function __toString(): string
    {
        return 'original';
    }
};

TextValue::setConverter(static fn(object $value): ?string => match ($value) {
    ExampleText::SAVE => '<Save>',
    $custom => 'override',
    default => null,
});
try {
    $tree = Html::div(ExampleText::SAVE)->text(' ', ExampleText::SAVE)->append($custom);
    expectSame('<div>&lt;Save&gt; &lt;Save&gt;override</div>', (string)$tree, 'Text and children convert once');
    expectSame('original', (string)$custom, 'PHP string conversion stays independent');
    expectSame('<div><b>OK</b></div>', (string)Html::div(Html::b('OK')), 'Nodes retain markup');
    expectSame('<div>&lt;b&gt;OK&lt;/b&gt;</div>', (string)Html::div()->text(Html::b('OK')), 'Explicit text escapes nodes');
    expectSame('42', TextValue::resolve(new class implements Stringable {
        public function __toString(): string
        {
            return '42';
        }
    }), 'Null delegates to Stringable');
    TextValue::setConverter(static fn(object $value): string => '');
    expectSame('', TextValue::resolve($custom), 'Empty text overrides Stringable');
} finally {
    TextValue::setConverter(null);
}
expectSame('original', TextValue::resolve($custom), 'Reset restores Stringable');
expectException(TypeError::class, static fn() => Html::div(ExampleText::SAVE));

echo 'Core regressions passed.', PHP_EOL;
