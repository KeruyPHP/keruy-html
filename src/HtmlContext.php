<?php

namespace KeruyPHP\KeruyHtml;

final class HtmlContext
{
    /** @var list<HtmlElement> */
    private static array $stack = [];

    public static function current(): ?HtmlElement
    {
        return self::$stack[count(self::$stack) - 1] ?? null;
    }

    /**
     * @template T of HtmlNode
     * @param callable(): T $factory
     * @return T
     */
    public static function mount(callable $factory): HtmlNode
    {
        $parent = self::current();
        $node = self::isolated($factory);
        $parent?->append($node);

        return $node;
    }

    /**
     * @template T
     * @param callable(): T $callback
     * @return T
     */
    public static function isolated(callable $callback): mixed
    {
        $previousStack = self::$stack;
        self::$stack = [];

        try {
            return $callback();
        } finally {
            self::$stack = $previousStack;
        }
    }

    public static function pop(): void
    {
        array_pop(self::$stack);
    }

    public static function push(HtmlElement $node): void
    {
        self::$stack[] = $node;
    }

    /**
     * @template T
     * @param callable(): T $callback
     * @return T
     */
    public static function scope(HtmlElement $parent, callable $callback): mixed
    {
        $previousStack = self::$stack;
        self::push($parent);

        try {
            return $callback();
        } finally {
            self::$stack = $previousStack;
        }
    }
}
