# Contributing

Open an [issue](https://github.com/altophp/code-slicer/issues) to discuss a change,
or send a focused pull request with its motivation and relevant tests.

Clone the repository and run `composer install` with PHP 8.4 or later. Before
submitting, run `composer qa` for coding style, static analysis, and tests.
`composer cs:fix` applies coding-style fixes when needed.

Documentation examples live in `docs/`; their displayed selections are exercised
by `tests/DocumentationExamplesTest.php`. Keep source bytes, indentation, and
original line numbers consistent when changing an example.
