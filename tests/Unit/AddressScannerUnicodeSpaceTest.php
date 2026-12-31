<?php

declare(strict_types=1);
/*
 * UrlLinker converts any web addresses in plain text into HTML hyperlinks.
 * Copyright (C) 2016-2026  Artur Weigandt  <https://wlabs.de/kontakt>

 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

namespace Art4\UrlLinker\Tests\Unit;

use Art4\UrlLinker\AddressScanner;
use Art4\UrlLinker\AddressToken;
use Art4\UrlLinker\DomainStorage;
use Art4\UrlLinker\PlainToken;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

/**
 * The Unicode spaces (\p{Zs}) end an address like the ASCII space does.
 */
#[CoversClass(AddressScanner::class)]
#[UsesClass(AddressToken::class)]
#[UsesClass(DomainStorage::class)]
#[UsesClass(PlainToken::class)]
final class AddressScannerUnicodeSpaceTest extends TestCase
{
    /**
     * The code points of the Unicode category Zs, without the ASCII space.
     */
    private const UNICODE_SPACES = [
        0xA0, 0x1680, 0x2000, 0x2001, 0x2002, 0x2003, 0x2004, 0x2005, 0x2006, 0x2007, 0x2008, 0x2009, 0x200A, 0x202F, 0x205F, 0x3000,
    ];

    /**
     * @param list<array<int, bool|string>> $expected
     */
    #[DataProvider('provideTextsWithUnicodeSpaces')]
    public function testScanEndsAddressesAtUnicodeSpaces(string $text, array $expected): void
    {
        $this->assertSame($expected, $this->scan($text));
    }

    /**
     * @return \Iterator<string, array{string, list<array<int, bool|string>>}>
     */
    public static function provideTextsWithUnicodeSpaces(): \Iterator
    {
        yield 'after a path' => [
            "e.com/voilà\u{A0}",
            [['address', false, 'e.com/voilà', 'http://e.com/voilà', 'e.com/voilà'], ['plain', "\u{A0}"]],
        ];
        yield 'after an empty query' => [
            "example.com?\u{A0}bar",
            [['address', false, 'example.com', 'http://example.com', 'example.com'], ['plain', "?\u{A0}bar"]],
        ];
        yield 'after an empty fragment' => [
            "example.com#\u{A0}bar",
            [['plain', "example.com#\u{A0}bar"]],
        ];
        yield 'after an email address' => [
            "foo@example.com\u{3000}bar",
            [['address', true, 'foo@example.com', 'foo@example.com', 'foo@example.com'], ['plain', "\u{3000}bar"]],
        ];

        foreach ([0x20, ...self::UNICODE_SPACES] as $codePoint) {
            $space = \mb_chr($codePoint, 'UTF-8');

            yield \sprintf('around a domain, U+%04X', $codePoint) => [
                "foo{$space}example.com{$space}bar",
                [['plain', "foo{$space}"], ['address', false, 'example.com', 'http://example.com', 'example.com'], ['plain', "{$space}bar"]],
            ];
        }
    }

    #[DataProvider('provideTemplatesWithSpace')]
    public function testScanTreatsEveryUnicodeSpaceLikeAnAsciiSpace(string $template, string $space): void
    {
        $expected = $this->scan(\str_replace('{space}', ' ', $template));
        $actual = $this->scan(\str_replace('{space}', $space, $template));

        $this->assertSame($expected, \array_map(static fn(array $token): array => \array_map(
            static fn(mixed $value): mixed => \is_string($value) ? \str_replace($space, ' ', $value) : $value,
            $token,
        ), $actual));
    }

    /**
     * @return \Iterator<string, array{string, string}>
     */
    public static function provideTemplatesWithSpace(): \Iterator
    {
        $templates = [
            'after a scheme url' => 'see http://example.com/path{space}bar',
            'after a path' => 'e.com/voilà{space}bar',
            'after a query' => 'e.com/p?a=1{space}bar',
            'after an empty query' => 'example.com?{space}bar',
            'after a fragment' => 'e.com/p#top{space}bar',
            'after an empty fragment' => 'example.com#{space}bar',
            'after an email address' => 'foo@example.com{space}bar',
            'after a trailing period' => 'Visit stackoverflow.com.{space}Next',
            'before and after a domain' => 'foo{space}example.com{space}bar',
        ];

        foreach (self::UNICODE_SPACES as $codePoint) {
            foreach ($templates as $name => $template) {
                yield \sprintf('%s, U+%04X', $name, $codePoint) => [$template, \mb_chr($codePoint, 'UTF-8')];
            }
        }
    }

    #[DataProvider('provideNearMissCharacters')]
    public function testScanKeepsCharactersThatAreNoSpaceInTheAddress(string $character): void
    {
        $this->assertSame(
            [['address', false, "e.com/a{$character}b", "http://e.com/a{$character}b", "e.com/a{$character}b"]],
            $this->scan("e.com/a{$character}b"),
        );
    }

    /**
     * Characters that sit next to the Unicode spaces but are not in \p{Zs}.
     *
     * @return \Iterator<string, array{string}>
     */
    public static function provideNearMissCharacters(): \Iterator
    {
        foreach ([0x2010, 0x200B, 0x3001] as $codePoint) {
            yield \sprintf('U+%04X', $codePoint) => [\mb_chr($codePoint, 'UTF-8')];
        }
    }

    /**
     * @return list<array<int, bool|string>>
     */
    private function scan(string $text): array
    {
        $scanner = new AddressScanner(
            allowFtpAddresses: false,
            allowUpperCaseUrlSchemes: false,
            validTlds: DomainStorage::getValidTlds(),
            skipAmbiguousTlds: false,
            ambiguousTlds: AddressScanner::getDefaultAmbiguousTlds(),
        );
        $arrays = [];

        foreach ($scanner->scan($text, decodeCharacterReferences: false) as $token) {
            $arrays[] = $token instanceof PlainToken
                ? ['plain', $token->text]
                : ['address', $token->isEmail, $token->url, $token->completeUrl, $token->linkText];
        }

        return $arrays;
    }
}
