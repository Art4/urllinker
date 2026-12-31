<?php

/*
 * PHPUnit for Infection (see infection.json5).
 *
 * Infection can only mutate a class that is not loaded yet. src/compat.php, which
 * Composer loads with the autoloader, creates class aliases and so loads UrlLinker,
 * UrlLinkerInterface and DomainStorage before Infection gets its turn. This script
 * marks the file as already loaded for Composer; tests/bootstrap.php loads it later.
 */

declare(strict_types=1);

$GLOBALS['__composer_autoload_files'][\md5('youthweb/urllinker:src/compat.php')] = true;

require __DIR__ . '/../vendor/phpunit/phpunit/phpunit';
