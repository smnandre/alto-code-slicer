# Code Slicer

Code Slicer extracts part of a source file while preserving its bytes,
language, source name, and original line numbers. Use it to publish excerpts
from real code, select a method for review, or pass a precise source range to
a highlighter.

For example, this selection returns the second line of an in-memory source:

```php
use Alto\Code\Slicer\CodeSource;

$slice = CodeSource::fromString("first\nsecond")->lines(2, 2);
echo $slice->content(); // second
```

This excerpt assumes Composer's autoloader is already loaded. The installation
guide shows a complete standalone script.

## Introduction

- [Installation](installation.md): install the package and verify it runs.
- [Getting started](getting-started.md): extract one PHP method and display its original line number.

## Selection

- [Text selection](text-and-lines.md): select exact lines or literal boundaries in any language.

## Languages

- [Choosing a language](languages/index.md): supported selectors and their limits.
- [PHP](languages/php.md)
- [JavaScript](languages/js.md)
- [TypeScript](languages/ts.md)
- [CSS](languages/css.md)
- [Twig](languages/twig.md)

## Reference

- [Public API](public-api.md): source and slice contracts, ranges, and selection rules.

## Boundaries

A `CodeSource` holds the complete input; a `CodeSlice` identifies an immutable
byte range within it. Selections retain their original context and do not
modify the source. Literal text selection does not balance nested syntax;
structural selectors handle the supported language boundaries. Code Slicer
returns source text and ranges; rendering belongs to the consuming application.

## Package

- [Changelog](https://github.com/altophp/code-slicer/blob/main/CHANGELOG.md)
- [Contributing](https://github.com/altophp/code-slicer/blob/main/CONTRIBUTING.md)
- [Support](https://github.com/altophp/code-slicer/blob/main/SUPPORT.md)
