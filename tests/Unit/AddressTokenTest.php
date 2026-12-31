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

use Art4\UrlLinker\AddressToken;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Small;
use PHPUnit\Framework\TestCase;

#[CoversClass(AddressToken::class)]
#[Small]
final class AddressTokenTest extends TestCase
{
    public function testExposesItsParts(): void
    {
        $token = new AddressToken(
            isEmail: false,
            url: 'example.com/path',
            completeUrl: 'http://example.com/path',
            linkText: 'example.com/path',
        );

        $this->assertFalse($token->isEmail);
        $this->assertSame('example.com/path', $token->url);
        $this->assertSame('http://example.com/path', $token->completeUrl);
        $this->assertSame('example.com/path', $token->linkText);
    }

    public function testExposesAnEmailAddress(): void
    {
        $token = new AddressToken(
            isEmail: true,
            url: 'user@example.com',
            completeUrl: 'mailto:user@example.com',
            linkText: 'user@example.com',
        );

        $this->assertTrue($token->isEmail);
    }
}
