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

namespace Art4\UrlLinker\Tests\Integration;

use Art4\UrlLinker\DomainStorage;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Medium;
use PHPUnit\Framework\TestCase;
use Youthweb\UrlLinker\DomainStorage as LegacyDomainStorage;
use Youthweb\UrlLinker\UrlLinker as LegacyUrlLinker;
use Youthweb\UrlLinker\UrlLinkerInterface as LegacyUrlLinkerInterface;

/**
 * Checks that the legacy Youthweb\UrlLinker names are registered as aliases.
 *
 * Creating the aliases is done when Composer loads src/compat.php, so these
 * tests run no line of their own and cover nothing.
 * See LegacyNamespaceTest for the behaviour of the aliased classes.
 */
#[CoversNothing]
#[Medium]
final class LegacyAliasTest extends TestCase
{
    public function testLegacyDomainStorageResolvesToCanonical(): void
    {
        $this->assertSame(DomainStorage::class, (new \ReflectionClass(LegacyDomainStorage::class))->getName());
        $this->assertSame(DomainStorage::getValidTlds(), LegacyDomainStorage::getValidTlds());
    }

    public function testAllLegacyNamesAreRegistered(): void
    {
        $this->assertTrue(\class_exists(LegacyUrlLinker::class));
        $this->assertTrue(\interface_exists(LegacyUrlLinkerInterface::class));
        $this->assertTrue(\class_exists(LegacyDomainStorage::class));
    }
}
