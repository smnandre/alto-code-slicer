# Text and lines

Use original line numbers for a fixed range, or literal text for known boundaries.
These selectors work on any text, including HTML, YAML, and Markdown. They do not
balance tags or infer indentation. Prefer [structural selectors](languages/index.md)
when the declaration has a stable name.

## Select original lines

After [installation](installation.md), save this as `extract.php` beside `vendor`:

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Alto\Code\Slicer\CodeSource;

$source = CodeSource::fromString("first\nsecond\nthird");
echo $source->lines(2, 2)->content(), "\n";
```

Run `php extract.php`. It prints:

```text
second
```

Line numbers are one-based and inclusive. They always refer to the complete
source, even when a previous selection has narrowed the slice.

## Chain literal boundaries

Save this input as `checkout.txt`. The selection assumes Composer's autoloader is loaded.

**Source: `checkout.txt`**

```text
Customer: Ada
Total: 42 EUR
Status: paid
```

**Selection**

```php
use Alto\Code\Slicer\CodeSource;

$slice = CodeSource::fromFile('checkout.txt')->slice()
    ->after('Total: ')
    ->before(' EUR');
echo $slice->content();
```

**Result**

```text
42
```

Both delimiters are excluded. Each call searches the first case-sensitive match
inside the current slice and returns a new slice. The previous slice and source
remain unchanged.

```text
Complete source -> after('Total: ') -> before(' EUR') -> "42"
Original source    narrower bytes     narrower bytes    original line 2
```

## Resolve a missing match

A missing literal raises `SourceTextNotFound`. Check spelling, whitespace, line
endings, and earlier selections before retrying. If the text occurs repeatedly,
narrow by original lines first. An empty delimiter raises `InvalidArgumentException`.
An invalid line range raises `InvalidSourceRange`; it cannot expand a narrowed slice.

Do not use literal delimiters to parse nested structures. For example, the first
closing HTML tag may belong to a nested element. Choose explicit line ranges or a
supported structural selector when the input can vary.

See [Public API](public-api.md) for byte ranges and exact exception contracts.
