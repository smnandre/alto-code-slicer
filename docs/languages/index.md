# Choosing a language

Use a structural selector when an excerpt should follow a named declaration
rather than fixed line numbers. The selector includes the matching closing
boundary and preserves the original indentation.

`CodeSource::fromFile()` identifies the language from the file. When creating
a source from a string, pass its language explicitly, for example
`CodeSource::fromString($code, 'css')`. Start with the whole source, then narrow
the slice to the containing class, rule, or block before selecting a member.

## Choose a language

| Source | Selectors | Guide |
| --- | --- | --- |
| PHP | Classes and methods, with attached documentation and attributes | [PHP](php.md) |
| JavaScript (`javascript`, `js`) | Functions, classes, and methods | [JavaScript](js.md) |
| TypeScript (`typescript`, `ts`) | Typed functions, classes, and methods | [TypeScript](ts.md) |
| CSS | Complete rules and at-rules, including nested bodies | [CSS](css.md) |
| Twig | Blocks and macros, including multiline and nested blocks | [Twig](twig.md) |

For HTML, SVG, YAML, Markdown, environment files, or a source without a
structural selector, use [text selection](../text-and-lines.md). Those selectors
match literal text and do not balance nested tags or braces.

## Selection behavior

Structural selectors use the first match within the current slice. Narrow the
slice first when a name occurs more than once. A missing symbol or an
unsupported capability raises an exception; it does not silently return the
whole source. Read the [public API](../public-api.md) for the selection rules and
range conventions.

## Earlier guide locations

Existing links to the [PHP](../php.md), [CSS](../css.md), [Twig](../twig.md), and
[combined JavaScript/TypeScript](../javascript-typescript.md) pages remain available
and lead to these guides.
