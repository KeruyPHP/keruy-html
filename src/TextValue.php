<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyHtml;

use Closure;
use Stringable;
use TypeError;

final class TextValue
{
    /** @var (Closure(object): ?string)|null */
    private static ?Closure $converter = null;

    private function __construct()
    {
    }

    public static function resolve(string|object $value): string
    {
        if (is_string($value)) {
            return $value;
        }

        $text = self::$converter?->__invoke($value);
        if ($text !== null) {
            return $text;
        }

        if ($value instanceof Stringable) {
            return (string)$value;
        }

        throw new TypeError('Cannot convert ' . $value::class . ' to text.');
    }

    /** @param (Closure(object): ?string)|null $converter */
    public static function setConverter(?Closure $converter): void
    {
        self::$converter = $converter;
    }
}
