# ALTO Code Slicer

Extract immutable source-code slices by line, text, or language structure while preserving exact
byte ranges and line numbers.

&nbsp; ![PHP Version](https://img.shields.io/badge/PHP-8.4%2B-00B7FF?logoColor=00B7FF&labelColor=050608)
&nbsp; ![CI](https://img.shields.io/github/actions/workflow/status/altophp/code-slicer/CI.yml?branch=main&label=Tests&labelColor=050608&color=00B7FF)
&nbsp; [![Packagist](https://img.shields.io/packagist/v/alto/code-slicer?label=Packagist&labelColor=050608&color=00B7FF)](https://packagist.org/packages/alto/code-slicer)
&nbsp; ![License](https://img.shields.io/github/license/altophp/code-slicer?label=License&labelColor=050608&color=00B7FF)
&nbsp; [![GitHub Sponsors](https://img.shields.io/github/sponsors/smnandre?logo=githubsponsors&logoColor=00B7FF&label=%20Sponsor&labelColor=050608&color=00B7FF)](https://github.com/sponsors/smnandre)

Code Slicer loads a complete source and progressively narrows an immutable `CodeSlice`. Every slice
keeps its language, source name, and original line numbers.

```php
use Alto\Code\Slicer\CodeSource;

$slice = CodeSource::fromFile('src/Command/BuildCommand.php')
    ->slice()
    ->method('execute');

echo $slice->content();
echo $slice->startLine();
```

Selection stops before presentation. Code Slicer returns source ranges and leaves syntax tokens,
annotations, highlighting, and rendering to downstream consumers.

## Installation

This package is currently distributed from its development branch; no stable
release is published yet. Use an explicit VCS repository for evaluation.

Install ALTO Code Slicer with Composer:

```bash
composer config repositories.alto-code-slicer vcs https://github.com/altophp/code-slicer
composer require alto/code-slicer:dev-main
```

Code Slicer requires PHP 8.4 or later, the tokenizer extension, and `alto/language`.

## Quick start

Load a file and select a complete declaration. Code Slicer finds its closing boundary:

```php
use Alto\Code\Slicer\CodeSource;

$slice = CodeSource::fromFile('Checkout.php')
    ->slice()
    ->class('Checkout')
    ->method('total');

echo $slice->content();
```

For a `Checkout` class with this method, the result includes its body and closing brace:

```php partial
    /**
     * Apply VAT to the order subtotal.
     */
    public function total(array $prices): float
    {
        return array_sum($prices) * 1.2;
    }
```

The original indentation, attached docblock, attributes, and source line numbers are preserved.
Every selector returns a new `CodeSlice`; the source and previous slices remain unchanged.

## Examples by language

All selectors are called from PHP. The selected source can be in any supported language.
The linked guides show each complete input file, the selection, and the exact result.

### JavaScript and TypeScript

Select a JavaScript function by name:

```php
$slice = CodeSource::fromFile('checkout.js')->slice()->function('formatPrice');
echo $slice->content();
```

Result:

```javascript
export function formatPrice(amount) {
    return `${amount.toFixed(2)} EUR`;
}
```

TypeScript uses the same selectors and retains parameter and return types:

```php
$slice = CodeSource::fromFile('Checkout.ts')->slice()->class('Checkout')->method('total');
echo $slice->content();
```

Result:

```typescript
    total(prices: number[]): number {
        return prices.reduce((sum, price) => sum + price, 0);
    }
```

[JavaScript and TypeScript examples](docs/javascript-typescript.md)

### CSS

Select a rule inside a specific media query:

```php
$slice = CodeSource::fromFile('checkout.css')
    ->slice()
    ->atRule('media', '(width >= 48rem)')
    ->rule('.checkout');
echo $slice->content();
```

Result:

```css
    .checkout {
        grid-template-columns: 2fr 1fr;
    }
```

[CSS examples](docs/css.md)

### Twig

Select the complete `title` block, including its matching `endblock`:

```php
$slice = CodeSource::fromFile('checkout.html.twig', 'twig')->slice()->block('title');
echo $slice->content();
```

Result:

```twig
{% block title %}
    {% if cart.items is not empty %}
        Your order ({{ cart.items|length }} items)
    {% else %}
        Your cart is empty
    {% endif %}
{% endblock title %}
```

Nested blocks are matched to their own closing tags. The caller only supplies the block name.

[Twig examples](docs/twig.md)

### Available selectors

| Source language | Structural selectors | Examples |
| --- | --- | --- |
| PHP | `class()`, `method()`, `beforeNextClass()`, `beforeNextMethod()`, `beforeMethod()`, `afterMethod()` | [PHP](docs/php.md) |
| JavaScript and TypeScript | PHP selectors plus `function()` | [JavaScript and TypeScript](docs/javascript-typescript.md) |
| CSS | `rule()`, `atRule()` | [CSS](docs/css.md) |
| Twig | `block()`, `macro()` | [Twig](docs/twig.md) |

HTML, SVG, YAML, Markdown, `.env`, and other text sources support line and literal-text
selection. See [text and line examples](docs/text-and-lines.md) for their current capabilities.

`fromFile()` resolves the language through `alto/language`. Pass a language explicitly when
needed, or use `CodeSource::fromString($code, 'twig')` for an in-memory source.

Missing symbols, unsupported structural selectors, and invalid ranges throw explicit exceptions.
See the [public API](docs/public-api.md) for matching rules and
[getting started](docs/getting-started.md) for source creation and line coordinates.

## Projection

`source()` and `range()` expose the complete source and the selected half-open byte range:

```php
$source = $slice->source();
$range = $slice->range();

$source->content(); // complete source
$range->start;      // inclusive
$range->end;        // exclusive
```

This lets a downstream adapter parse or highlight the complete source first, then project its text
and annotations onto the selected range. `content()` remains the exact, unmodified source region.

## Package boundary

`CodeSlice` is the raw result of source extraction. Its complete source and byte range let a
consumer analyze the full context before projecting the selected region into its own model.

Code Slicer deliberately provides no HTML, SVG, Markdown, syntax tokens, themes, remote loaders, or
source rewriting.

See the [documentation](docs/index.md) for installation, a guided example, and the public API.

## Contributing

Contributions of all kinds are welcome. Visit the
[project on GitHub](https://github.com/altophp/code-slicer) to
[report a bug](https://github.com/altophp/code-slicer/issues/new),
[suggest a feature](https://github.com/altophp/code-slicer/issues/new), or
[open a pull request](https://github.com/altophp/code-slicer/pulls). Before submitting code, run:

```bash
# Runs PHP CS Fixer, PHPStan, and PHPUnit
composer qa
```

Changes to public behavior should include tests and documentation.

## Support

ALTO Code Slicer is open source. You can support its continued development through
[GitHub Sponsors](https://github.com/sponsors/smnandre).

Sharing this package with others or
[starring it on GitHub](https://github.com/altophp/code-slicer) is also much appreciated.

## License

ALTO Code Slicer is released by [ALTO PHP](https://altophp.com) under the
[MIT License](LICENSE).
