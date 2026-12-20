<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyHtml;

use Closure;
use Generator;
use InvalidArgumentException;
use JsonException;
use KeruyPHP\KeruyBulma\Bulma;
use LogicException;

/**
 * @method HtmlElement class(string $string)
 */
class HtmlElement implements HtmlNode
{
    private const array RAW_TEXT = ['script', 'style'];
    private const array VOID = [
        'area',
        'base',
        'br',
        'col',
        'embed',
        'hr',
        'img',
        'input',
        'link',
        'meta',
        'param',
        'source',
        'track',
        'wbr',
    ];
    /** @var array<string, callable(HtmlElement): mixed> */
    private static array $extensions = [];
    /** @var list<HtmlNode> */
    protected array $children = [];
    /** @var array<int, true> */
    private array $appendedNodeIds = [];
    private array $attrs = [];
    private bool $pretty = false;
    private string $prettyIndent = '  ';
    private bool $rawText;
    private string $tag;
    private bool $void;

    public function __construct(string $tag)
    {
        $tag = trim($tag);
        $this->tag = $tag;
        $low = strtolower($tag);
        $this->void = in_array($low, self::VOID, true);
        $this->rawText = in_array($low, self::RAW_TEXT, true);
    }

    public static function extend(string $name, callable $factory): void
    {
        self::$extensions[$name] = $factory;
    }

    private static function hasStringBooleanValue(string $name): bool
    {
        return match ($name[0] ?? '') {
            'd', 'D' => self::isDataAttribute($name),
            'a', 'A' => self::isAriaAttribute($name),
            default => false,
        };
    }

    private static function isAriaAttribute(string $name): bool
    {
        return strncasecmp($name, 'aria-', 5) === 0;
    }

    private static function isChildCallback(mixed $value): bool
    {
        return $value instanceof Closure
            || (is_array($value) && !(($value[0] ?? null) instanceof HtmlNode) && is_callable($value));
    }

    private static function isDataAttribute(string $name): bool
    {
        return strncasecmp($name, 'data-', 5) === 0;
    }

    public function __call(string $name, array $args): static
    {
        $this->setAttr($name, array_key_exists(0, $args) ? $args[0] : true);
        return $this;
    }

    /**
     * @throws JsonException
     */
    public function __toString(): string
    {
        return $this->pretty
            ? $this->renderPretty(0, $this->prettyIndent)
            : $this->renderMinified($this->buildAttrs());
    }

    public function append(mixed ...$children): static
    {
        foreach ($children as $child) {
            if ($this->void && !self::isChildCallback($child)) {
                continue;
            }

            $this->appendOne($child);
        }

        return $this;
    }

    public function aria(string $key, mixed $value = true): static
    {
        /** @noinspection PhpUnnecessaryCurlyVarSyntaxInspection */
        return $this->prop("aria-{$key}", $value);
    }

    public function attrs(array $attrs): static
    {
        foreach ($attrs as $name => $value) {
            if (is_int($name)) {
                $name = (string)$value;
                $this->attrs[$name] = self::hasStringBooleanValue($name) ? '' : true;
            } else {
                $this->setAttr($name, $value);
            }
        }
        return $this;
    }

    public function bulma(): Bulma
    {
        return (self::$extensions['bulma'])($this);
    }

    /** @internal */
    public function containsElement(self $element): bool
    {
        foreach ($this->children as $child) {
            if ($child === $element || (($child instanceof self || $child instanceof HtmlFragment)
                    && $child->containsElement($element))) {
                return true;
            }
        }

        return false;
    }

    public function data(string $key, mixed $value): static
    {
        /** @noinspection PhpUnnecessaryCurlyVarSyntaxInspection */
        return $this->prop("data-{$key}", $value);
    }

    final public function element(
        string $tag,
        array $attributes = [],
        mixed ...$children,
    ): HtmlElement {
        if ($this->void) {
            throw new LogicException(
                'Void elements cannot have children.'
            );
        }

        $child = HtmlContext::isolated(static function () use ($tag, $attributes, $children): HtmlElement {
            $child = Html::tag($tag, []);
            $child->attrs($attributes);
            if ($children !== []) {
                HtmlContext::scope($child, static fn() => $child->append(...$children));
            }

            return $child;
        });
        $this->append($child);

        return $child;
    }

    public function pretty(string $indent = '  '): static
    {
        $this->pretty = true;
        $this->prettyIndent = $indent;
        return $this;
    }

    public function prop(string $key, mixed $value): static
    {
        $this->attrs[$key] = $value;
        return $this;
    }

    public function raw(string ...$parts): static
    {
        return $this->append(...array_map(static fn(string $part): HtmlRaw => HtmlUtil::raw($part), $parts));
    }

    public function text(string|object ...$parts): static
    {
        foreach ($parts as $key => $part) {
            if (is_object($part)) {
                $parts[$key] = HtmlUtil::text(TextValue::resolve($part));
            }
        }

        return $this->append(...$parts);
    }

    /**
     * @throws JsonException
     */
    protected function buildAttrs(): string
    {
        $parts = [];

        foreach ($this->attrs as $name => $value) {
            $name = (string)$name;
            $encodedName = $name;
            if (preg_match('~\A[A-Za-z0-9_:-]+\z~', $name) !== 1) {
                if (preg_match('~\A[^\x00-\x20\x7F-\x9F"\'<>/=]+\z~u', $name) !== 1) {
                    throw new InvalidArgumentException('Invalid HTML attribute name.');
                }
                $encodedName = HtmlUtil::escape($name, ENT_QUOTES);
            }

            if (!is_scalar($value) && is_callable($value)) {
                $value = $value($name, $this);
            }

            if (is_bool($value) && self::hasStringBooleanValue($name)) {
                $value = $value ? 'true' : 'false';
            }

            if ($value === false || $value === null) {
                continue;
            }

            if ($value === true) {
                $parts[] = $encodedName;
                continue;
            }

            if (is_array($value)) {
                $value = $this->resolveArrayAttr($name, $value);
                if ($value === null) {
                    continue;
                }
            }

            if (!is_scalar($value) && self::isDataAttribute($name)) {
                $value = json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            }

            $parts[] = $encodedName . '="' . HtmlUtil::escape((string)$value) . '"';
        }

        return $parts === [] ? '' : ' ' . implode(' ', $parts);
    }

    private function appendOne(mixed $value): void
    {
        if ($value === null || $value === false) {
            return;
        }

        if (!is_array($value) && !is_object($value)) {
            $text = (string)$value;
            $this->children[] = $this->rawText ? HtmlUtil::raw($text) : HtmlUtil::text($text);
            return;
        }

        if (self::isChildCallback($value)) {
            HtmlContext::scope($this, function () use ($value): void {
                $result = $value($this);
                if (!$this->void) {
                    $this->appendOne($result);
                }
            });
            return;
        }

        if ($value instanceof Generator) {
            HtmlContext::scope($this, function () use ($value): void {
                foreach ($value as $chunk) {
                    $this->appendOne($chunk);
                }
            });
            return;
        }

        if (is_array($value)) {
            foreach ($value as $item) {
                $this->appendOne($item);
            }
            return;
        }

        if ($value instanceof HtmlNode) {
            // A callback can return or yield a node already attached by Html::tag().
            $id = spl_object_id($value);
            if ($value === $this || isset($this->appendedNodeIds[$id])) {
                return;
            }

            if (($value instanceof self || $value instanceof HtmlFragment) && $value->containsElement($this)) {
                throw new LogicException('Adding this element would create a cycle.');
            }

            $this->children[] = $value;
            $this->appendedNodeIds[$id] = true;
            return;
        }

        $this->children[] = HtmlUtil::text(TextValue::resolve($value));
    }

    /**
     * @throws JsonException
     */
    private function renderMinified(string $attrStr, bool $compactChildren = false): string
    {
        if ($this->void) {
            /** @noinspection PhpUnnecessaryCurlyVarSyntaxInspection */
            return "<{$this->tag}{$attrStr}>";
        }

        $inner = '';
        foreach ($this->children as $child) {
            $inner .= $compactChildren && $child instanceof self
                ? $child->renderMinified($child->buildAttrs(), true)
                : (string)$child;
        }
        /** @noinspection PhpUnnecessaryCurlyVarSyntaxInspection */
        return "<{$this->tag}{$attrStr}>{$inner}</{$this->tag}>";
    }

    /**
     * @throws JsonException
     */
    private function renderPretty(int $depth, string $indent): string
    {
        $pad = str_repeat($indent, $depth);
        $attrStr = $this->buildAttrs();
        if ($this->void || $this->children === []) {
            return $pad . $this->renderMinified($attrStr, true) . PHP_EOL;
        }

        foreach ($this->children as $child) {
            if (!$child instanceof self) {
                return $pad . $this->renderMinified($attrStr, true) . PHP_EOL;
            }
        }

        if ($this->rawText || in_array(strtolower($this->tag), ['pre', 'textarea'], true)) {
            return $pad . $this->renderMinified($attrStr, true) . PHP_EOL;
        }

        $inner = '';
        foreach ($this->children as $child) {
            $inner .= $child->renderPretty($depth + 1, $indent);
        }
        /** @noinspection PhpUnnecessaryCurlyVarSyntaxInspection */
        return "{$pad}<{$this->tag}{$attrStr}>\n{$inner}{$pad}</{$this->tag}>" . PHP_EOL;
    }

    private function resolveArrayAttr(string $name, array $values): ?string
    {
        if (self::isDataAttribute($name)) {
            try {
                return json_encode($values, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            } catch (JsonException $e) {
                throw new InvalidArgumentException(
                    "Failed to encode data attribute '{$name}' as JSON: " . $e->getMessage(),
                    0,
                    $e
                );
            }
        }

        $result = [];

        foreach ($values as $k => $v) {
            if (is_int($k)) {
                if ($v !== '' && $v !== false && $v !== null) {
                    $result[] = (string)$v;
                }
            } elseif ($v) {
                $result[] = $k;
            }
        }

        return $result === [] ? null : implode(' ', $result);
    }

    private function setAttr(string $name, mixed $value): void
    {
        if (self::hasStringBooleanValue($name)) {
            $this->attrs[$name] = $value;
            return;
        }

        if ($value === null || $value === false || $value === true) {
            $this->attrs[$name] = $value;
            return;
        }

        if (!is_string($value) && is_callable($value)) {
            $this->attrs[$name] = $value;
            return;
        }

        if (is_array($value)) {
            if (isset($this->attrs[$name]) && is_array($this->attrs[$name])) {
                foreach ($value as $k => $v) {
                    if (is_int($k)) {
                        $this->attrs[$name][] = $v;
                    } else {
                        $this->attrs[$name][$k] = $v;
                    }
                }
            } else {
                $this->attrs[$name] = $value;
            }
            return;
        }

        $str = (string)$value;
        if (isset($this->attrs[$name]) && is_array($this->attrs[$name])) {
            $this->attrs[$name][] = $str;
        } else {
            $this->attrs[$name] = [$str];
        }
    }
}
