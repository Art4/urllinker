<?php

declare(strict_types=1);
/*
 * UrlLinker converts any web addresses in plain text into HTML hyperlinks.
 * Copyright (C) 2016-2027  Artur Weigandt  <https://wlabs.de/kontakt>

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

use ArrayIterator;
use Art4\UrlLinker\AddressScanner;
use Art4\UrlLinker\AddressToken;
use Art4\UrlLinker\DomainStorage;
use Art4\UrlLinker\PlainToken;
use Art4\UrlLinker\UrlLinker;
use Art4\UrlLinker\UrlLinkerInterface;
use EmptyIterator;
use Exception;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Small;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use UnexpectedValueException;

#[CoversClass(UrlLinker::class)]
#[UsesClass(AddressScanner::class)]
#[UsesClass(AddressToken::class)]
#[UsesClass(DomainStorage::class)]
#[UsesClass(PlainToken::class)]
#[Small]
final class UrlLinkerTest extends TestCase
{
    public function testUrlLinkerImplementsUrlLinkerInterface(): void
    {
        $urlLinker = new UrlLinker();

        $this->assertInstanceOf(UrlLinkerInterface::class, $urlLinker);
    }

    public function testProvidingClosureAsHtmlLinkCreator(): void
    {
        $urlLinker = new UrlLinker([
            'htmlLinkCreator' => function (): never {
                throw new Exception('it works');
            },
        ]);

        $this->expectExceptionObject(new Exception('it works'));

        $urlLinker->linkUrlsAndEscapeHtml('http://example.com');
    }

    #[DataProvider('wrongCreatorProvider')]
    public function testWrongHtmlLinkCreatorThrowsInvalidArgumentException(mixed $wrongCreator): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageMatches('/^Option "htmlLinkCreator" must be of type "Closure", "/');

        // @phpstan-ignore argument.type (the wrong value is what is tested)
        new UrlLinker([
            'htmlLinkCreator' => $wrongCreator,
        ]);
    }

    public function testProvidingClosureAsEmailLinkCreator(): void
    {
        $urlLinker = new UrlLinker([
            'emailLinkCreator' => function (): never {
                throw new Exception('it works');
            },
        ]);

        $this->expectExceptionObject(new Exception('it works'));

        $urlLinker->linkUrlsAndEscapeHtml('mail@example.com');
    }

    #[DataProvider('wrongCreatorProvider')]
    public function testWrongEmailLinkCreatorThrowsInvalidArgumentException(mixed $wrongCreator): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageMatches('/^Option "emailLinkCreator" must be of type "Closure", "/');

        // @phpstan-ignore argument.type (the wrong value is what is tested)
        new UrlLinker([
            'emailLinkCreator' => $wrongCreator,
        ]);
    }

    public function testSettingValidTldsConfig(): void
    {
        $urlLinker = new UrlLinker([
            'validTlds' => ['.com' => true, '.org' => true],
        ]);

        $this->assertSame(
            'Replace <a href="http://example.com">example.com</a> but not http://example.net',
            $urlLinker->linkUrlsAndEscapeHtml('Replace http://example.com but not http://example.net')
        );
    }

    public function testNotAllowingFtpAddresses(): void
    {
        $urlLinker = new UrlLinker([
            'allowFtpAddresses' => false,
            'validTlds' => ['.com' => true],
        ]);

        $text = '<div>ftp://example.com</div>';
        $expectedText = '&lt;div&gt;ftp://<a href="http://example.com">example.com</a>&lt;/div&gt;';

        $this->assertSame($expectedText, $urlLinker->linkUrlsAndEscapeHtml($text));

        $html = '<div>ftp://example.com</div>';
        $expectedHtml = '<div>ftp://<a href="http://example.com">example.com</a></div>';

        $this->assertSame($expectedHtml, $urlLinker->linkUrlsInTrustedHtml($html));
    }

    public function testAllowingFtpAddresses(): void
    {
        $urlLinker = new UrlLinker([
            'allowFtpAddresses' => true,
            'validTlds' => ['.com' => true],
        ]);

        $text = '<div>ftp://example.com</div>';
        $expectedText = '&lt;div&gt;<a href="ftp://example.com">example.com</a>&lt;/div&gt;';

        $this->assertSame($expectedText, $urlLinker->linkUrlsAndEscapeHtml($text));

        $html = '<div>ftp://example.com</div>';
        $expectedHtml = '<div><a href="ftp://example.com">example.com</a></div>';

        $this->assertSame($expectedHtml, $urlLinker->linkUrlsInTrustedHtml($html));
    }

    public function testProvidingAllowingFtpAddressesNotAsBooleanThrowsInvalidArgumentException(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException('Option "allowFtpAddresses" must be of type "boolean", "string" given.'));

        // @phpstan-ignore argument.type (the wrong value is what is tested)
        new UrlLinker([
            'allowFtpAddresses' => 'true',
        ]);
    }

    public function testNotAllowingUpperCaseSchemes(): void
    {
        $urlLinker = new UrlLinker([
            'allowUpperCaseUrlSchemes' => false,
            'validTlds' => ['.com' => true],
        ]);

        $text = '<div>HTTP://example.com</div>';
        $expectedText = '&lt;div&gt;HTTP://<a href="http://example.com">example.com</a>&lt;/div&gt;';

        $this->assertSame($expectedText, $urlLinker->linkUrlsAndEscapeHtml($text));

        $html = '<div>HTTP://example.com</div>';
        $expectedHtml = '<div>HTTP://<a href="http://example.com">example.com</a></div>';

        $this->assertSame($expectedHtml, $urlLinker->linkUrlsInTrustedHtml($html));
    }

    public function testAllowingUpperCaseSchemes(): void
    {
        $urlLinker = new UrlLinker([
            'allowUpperCaseUrlSchemes' => true,
            'validTlds' => ['.com' => true],
        ]);

        $text = '<div>HTTP://example.com</div>';
        $expectedText = '&lt;div&gt;<a href="HTTP://example.com">example.com</a>&lt;/div&gt;';

        $this->assertSame($expectedText, $urlLinker->linkUrlsAndEscapeHtml($text));

        $html = '<div>HTTP://example.com</div>';
        $expectedHtml = '<div><a href="HTTP://example.com">example.com</a></div>';

        $this->assertSame($expectedHtml, $urlLinker->linkUrlsInTrustedHtml($html));
    }

    public function testProvidingAllowingUpperCaseSchemesNotAsBooleanThrowsInvalidArgumentException(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException('Option "allowUpperCaseUrlSchemes" must be of type "boolean", "string" given.'));

        // @phpstan-ignore argument.type (the wrong value is what is tested)
        new UrlLinker([
            'allowUpperCaseUrlSchemes' => 'true',
        ]);
    }

    public function testRemovedCutUrlsAtEntitiesOptionIsIgnored(): void
    {
        $html = 'http://example.com?a=b&amp;c=d';

        $this->assertSame(
            (new UrlLinker())->linkUrlsInTrustedHtml($html),
            (new UrlLinker(['cutUrlsAtEntities' => true]))->linkUrlsInTrustedHtml($html)
        );
    }

    public function testProvidingSkipAmbiguousTldsNotAsBooleanThrowsInvalidArgumentException(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException('Option "skipAmbiguousTlds" must be of type "boolean", "string" given.'));

        // @phpstan-ignore argument.type (the wrong value is what is tested)
        new UrlLinker([
            'skipAmbiguousTlds' => 'true',
        ]);
    }

    public function testSettingCustomAmbiguousTldsConfig(): void
    {
        $urlLinker = new UrlLinker([
            'skipAmbiguousTlds' => true,
            'ambiguousTlds' => ['.zip' => true],
        ]);

        $this->assertSame(
            'Replace <a href="http://app.py">app.py</a> but not foobar.zip',
            $urlLinker->linkUrlsAndEscapeHtml('Replace app.py but not foobar.zip')
        );
    }

    /**
     * @param 'http'|'https' $scheme
     */
    #[DataProvider('provideDefaultSchemes')]
    public function testSettingDefaultScheme(string $scheme): void
    {
        $urlLinker = new UrlLinker(['defaultScheme' => $scheme]);

        $text = 'example.com and http://example.org';
        $expected = '<a href="' . $scheme . '://example.com">example.com</a> and <a href="http://example.org">example.org</a>';

        $this->assertSame($expected, $urlLinker->linkUrlsAndEscapeHtml($text));
        $this->assertSame($expected, $urlLinker->linkUrlsInTrustedHtml($text));
    }

    /**
     * @return \Iterator<string, array{'http'|'https'}>
     */
    public static function provideDefaultSchemes(): \Iterator
    {
        yield 'http' => ['http'];
        yield 'https' => ['https'];
    }

    #[DataProvider('provideInvalidDefaultSchemes')]
    public function testProvidingInvalidDefaultSchemeThrowsInvalidArgumentException(mixed $scheme): void
    {
        $this->expectExceptionObject(new InvalidArgumentException('Option "defaultScheme" must be "http" or "https".'));

        // @phpstan-ignore argument.type (the wrong value is what is tested)
        new UrlLinker(['defaultScheme' => $scheme]);
    }

    /**
     * @return \Iterator<string, array{mixed}>
     */
    public static function provideInvalidDefaultSchemes(): \Iterator
    {
        yield 'with separator' => ['https://'];
        yield 'upper case' => ['HTTPS'];
        yield 'ftp' => ['ftp'];
        yield 'script' => ['javascript'];
        yield 'empty string' => [''];
        yield 'boolean' => [true];
        yield 'null' => [null];
    }

    public function testFirstInvalidOptionInCheckOrderThrows(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException('Option "allowFtpAddresses" must be of type "boolean", "string" given.'));

        // @phpstan-ignore argument.type (the wrong value is what is tested)
        new UrlLinker([
            'skipAmbiguousTlds' => 'true',
            'allowFtpAddresses' => 'true',
        ]);
    }

    public function testUnknownOptionIsIgnored(): void
    {
        $urlLinker = new UrlLinker([
            'unknownOption' => 'any value',
            'validTlds' => ['.com' => true],
        ]);

        $this->assertSame(
            '<a href="http://example.com">example.com</a>',
            $urlLinker->linkUrlsAndEscapeHtml('example.com')
        );
    }

    #[DataProvider('provideInvalidTldMaps')]
    public function testProvidingTldsNotAsMapOfTldToBooleanThrowsInvalidArgumentException(string $option, mixed $value): void
    {
        $this->expectExceptionObject(new InvalidArgumentException(\sprintf(
            'Option "%s" must map each TLD to a boolean, like [\'.com\' => true].',
            $option
        )));

        // @phpstan-ignore argument.type (the wrong value is what is tested)
        new UrlLinker([$option => $value]);
    }

    /**
     * @return \Iterator<string, array{string, mixed}>
     */
    public static function provideInvalidTldMaps(): \Iterator
    {
        foreach (['validTlds', 'ambiguousTlds'] as $option) {
            yield $option . ' as a list' => [$option, ['.com', '.org']];
            yield $option . ' with an integer flag' => [$option, ['.com' => 1]];
            yield $option . ' with one wrong entry' => [$option, ['.com' => true, '.org' => 'yes']];
            yield $option . ' without a TLD as key' => [$option, [true]];
            yield $option . ' as a string' => [$option, '.com'];
            yield $option . ' as null' => [$option, null];
        }
    }

    /**
     * @return array<string,mixed>
     */
    public static function wrongCreatorProvider(): array
    {
        return self::getAllExcept(['closure']);
    }

    /**
     * Retrieve an array in data provider format with a selection of all typical PHP data types
     * *except* the named types specified in the $except parameter.
     *
     * @see https://github.com/WordPress/Requests/pull/710
     *
     * @param string[] ...$except One or more arrays containing the names of the types to exclude.
     *
     * @return array<string,mixed>
     */
    private static function getAllExcept(array ...$except): array
    {
        $except = \array_flip(\array_merge(...$except));

        return \array_diff_key(self::getAll(), $except);
    }

    /**
     * Retrieve an array in data provider format with all typical PHP data types.
     *
     * @see https://github.com/WordPress/Requests/pull/710
     *
     * @return array<string, mixed>
     */
    private static function getAll(): array
    {
        return [
            'null' => [
                null,
            ],
            'boolean false' => [
                false,
            ],
            'boolean true' => [
                true,
            ],
            'integer 0' => [
                0,
            ],
            'negative integer' => [
                -123,
            ],
            'positive integer' => [
                786687,
            ],
            'float 0.0' => [
                0.0,
            ],
            'negative float' => [
                5.600e-3,
            ],
            'positive float' => [
                124.7,
            ],
            'empty string' => [
                '',
            ],
            'numeric string' => [
                '123',
            ],
            'textual string' => [
                'foobar',
            ],
            'textual string starting with numbers' => [
                '123 My Street',
            ],
            'empty array' => [
                [],
            ],
            'array with values, no keys' => [
                [1, 2, 3],
            ],
            'array with values, string keys' => [
                ['a' => 1, 'b' => 2],
            ],
            'callable as array with instanciated object' => [
                [self::class, '__construct'],
            ],
            'closure' => [
                fn(): bool => true,
            ],
            'plain object' => [
                new stdClass(),
            ],
            'ArrayIterator object' => [
                new ArrayIterator([1, 2, 3]),
            ],
            'Iterator object, no array access' => [
                new EmptyIterator(),
            ],
        ];
    }

    public function testTrustedHtmlKeepsTagsAndDoesNotLinkInsideAnchors(): void
    {
        $this->assertSame(
            '<p><a href="/">example.com</a> <a href="http://example.org">example.org</a></p>',
            (new UrlLinker())->linkUrlsInTrustedHtml('<p><a href="/">example.com</a> example.org</p>')
        );
    }

    public function testTrustedHtmlTreatsReferenceToUrlCharacterAsPartOfTheUrl(): void
    {
        $this->assertSame(
            '<a href="http://example.com/?a=1&amp;b=2">example.com/</a>',
            (new UrlLinker())->linkUrlsInTrustedHtml('http://example.com/?a=1&amp;b=2')
        );
    }

    public function testTrustedHtmlTreatsReferenceToNonUrlCharacterAsBoundary(): void
    {
        $this->assertSame(
            '&lt;<a href="http://example.com">example.com</a>&gt;',
            (new UrlLinker())->linkUrlsInTrustedHtml('&lt;example.com&gt;')
        );
    }

    public function testTrustedHtmlWithEmailAddressObfuscatesTheAtSign(): void
    {
        $this->assertSame(
            '<a href="mailto:mail&#64;example.com">mail&#64;example.com</a>',
            (new UrlLinker())->linkUrlsInTrustedHtml('mail@example.com')
        );
    }

    public function testTrustedHtmlThatPcreCannotParseStaysUnchanged(): void
    {
        $html = '<a ' . \str_repeat('b="c" ', 100) . '>example.com</a> example.net';
        $urlLinker = new UrlLinker();
        $backtrackLimit = (string) \ini_get('pcre.backtrack_limit');

        \ini_set('pcre.backtrack_limit', '10');

        try {
            $result = $urlLinker->linkUrlsInTrustedHtml($html);
        } finally {
            \ini_set('pcre.backtrack_limit', $backtrackLimit);
        }

        $this->assertSame($html, $result);
    }

    /**
     * @param 'htmlLinkCreator'|'emailLinkCreator' $option
     */
    #[DataProvider('provideLinkCreatorsAndAddresses')]
    public function testLinkCreatorReturningNoStringThrows(string $option, string $address): void
    {
        // @phpstan-ignore argument.type (the wrong value is what is tested)
        $urlLinker = new UrlLinker([$option => static fn(): int => 1]);

        $this->expectExceptionObject(new UnexpectedValueException(
            'Return value of Closure for "' . $option . '" must return value of type "string", "integer" given.'
        ));

        $urlLinker->linkUrlsAndEscapeHtml($address);
    }

    /**
     * @return \Iterator<string, array{string, string}>
     */
    public static function provideLinkCreatorsAndAddresses(): \Iterator
    {
        yield 'html link creator' => ['htmlLinkCreator', 'example.com'];
        yield 'email link creator' => ['emailLinkCreator', 'mail@example.com'];
    }
}
