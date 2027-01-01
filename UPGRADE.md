# Upgrade guide

## From 2.x to 3.0

### The legacy namespace `Youthweb\UrlLinker`

3.0 removes the aliases. 2.x gave no notice, so search for the old names before you upgrade; you can already replace them on 2.2 or later.

Do not rely on errors to find them all. `new` and static calls with an old name fail with a "class not found" error, and a parameter typed with an old name throws a `TypeError`. But `instanceof` just returns `false` and a `catch` just does not match, without any error.

| Before | After |
|---|---|
| `Youthweb\UrlLinker\UrlLinker` | `Art4\UrlLinker\UrlLinker` |
| `Youthweb\UrlLinker\UrlLinkerInterface` | `Art4\UrlLinker\UrlLinkerInterface` |
| `Youthweb\UrlLinker\DomainStorage` | `Art4\UrlLinker\DomainStorage` |

The Composer package name `youthweb/urllinker` does not change.

Find the remaining uses:

```sh
grep -rn 'Youthweb\\UrlLinker' src
```

Replace them with the canonical namespace by hand, or with [Rector](https://getrector.com):

```php
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;

return RectorConfig::configure()
    ->withConfiguredRule(RenameClassRector::class, [
        'Youthweb\\UrlLinker\\UrlLinker' => 'Art4\\UrlLinker\\UrlLinker',
        'Youthweb\\UrlLinker\\UrlLinkerInterface' => 'Art4\\UrlLinker\\UrlLinkerInterface',
        'Youthweb\\UrlLinker\\DomainStorage' => 'Art4\\UrlLinker\\DomainStorage',
    ]);
```

Also check names written as strings, for example in the configuration of a service container.

### PHP 8.3 is required

3.0 no longer supports PHP 8.2, which reached its end of life. Composer keeps installing 2.x on PHP 8.2.

### `validTlds` and `ambiguousTlds` must map each TLD to a boolean

Anything else throws an `InvalidArgumentException`, also an object such as an `ArrayObject` or the result of `json_decode()`, which 2.x turned into an array. Before 3.0 the value of an entry was ignored, so `['.com' => 1]` worked, and a list was accepted but did not work.

| Before | After |
|---|---|
| `['.com' => 1]` | `['.com' => true]` |
| `['.com', '.org']` | `['.com' => true, '.org' => true]` |

To turn a list into a map: `array_fill_keys($tlds, true)`.

A TLD with `false` still counts as listed, as before. To leave a TLD out, remove its entry.

### The options have exact types

The PHPDoc of the constructor now describes each option. Static analysis reports a wrong value, and may report a configuration array that is only typed as `array<string,mixed>`. Unknown options stay allowed.

### The config option `cutUrlsAtEntities` is removed

`linkUrlsInTrustedHtml()` no longer splits URLs at character references that stand for URL characters (for example `&amp;`). The option is ignored like any unknown option, so code that still sets it to `true` gets the default behavior without an error. Remove it.

## From 2.2 to 2.3

Nothing breaks. 2.3 deprecates two things that the next major version removes.

### The legacy namespace `Youthweb\UrlLinker`

The old names are deprecated aliases that 3.0 removes, see [From 2.x to 3.0](#from-2x-to-30).

### The config option `cutUrlsAtEntities`

Do not set it. The default already links URLs across character references that stand for URL characters (for example `&amp;`). Setting it to `true` triggers an `E_USER_DEPRECATED` notice.
