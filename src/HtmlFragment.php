<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyHtml;

final readonly class HtmlFragment implements HtmlNode
{
    private HtmlElement $container;

    public function __construct(mixed ...$children)
    {
        // Keep the collector out of the rendered tree, including KeruyHtml's pretty rendering.
        $this->container = new class ('div') extends HtmlElement {
            public function __toString(): string
            {
                return implode('', $this->children);
            }
        };

        HtmlContext::isolated(fn() => $this->container->append(...$children));
    }

    /** @internal */
    public function containsElement(HtmlElement $element): bool
    {
        return $this->container === $element || $this->container->containsElement($element);
    }

    public function __toString(): string
    {
        return HtmlContext::isolated(fn(): string => (string)$this->container);
    }
}
