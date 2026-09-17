<?php

declare(strict_types=1);

/*
 * This file is part of the ALTO library.
 *
 * © 2026-present Simon André
 *
 * For full copyright and license information, please see
 * the LICENSE file distributed with this source code.
 */

namespace Alto\Code\Slicer\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DocumentationExamplesTest extends TestCase
{
    /**
     * @param array<string, string> $files
     */
    #[DataProvider('examples')]
    public function testDocumentedOutput(string $code, array $files, string $expected): void
    {
        $directory = sys_get_temp_dir() . '/alto-slicer-example-' . bin2hex(random_bytes(6));
        mkdir($directory);
        symlink(dirname(__DIR__) . '/vendor', $directory . '/vendor');
        try {
            foreach ($files as $name => $content) {
                file_put_contents($directory . '/' . $name, $content);
            }
            if (!str_starts_with($code, '<?php')) {
                $code = "<?php\nrequire __DIR__.'/vendor/autoload.php';\n" . $code;
            }
            file_put_contents($directory . '/run-example.php', $code);
            $process = proc_open(
                [PHP_BINARY, $directory . '/run-example.php'],
                [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes,
                $directory,
            );
            self::assertIsResource($process);
            fclose($pipes[0]);
            $output = stream_get_contents($pipes[1]);
            $errors = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            self::assertSame(0, proc_close($process), (string) $errors);
            self::assertSame('', $errors);
            self::assertSame($expected, $output);
        } finally {
            foreach (array_keys($files) as $name) {
                unlink($directory . '/' . $name);
            }
            if (is_file($directory . '/run-example.php')) {
                unlink($directory . '/run-example.php');
            }
            unlink($directory . '/vendor');
            rmdir($directory);
        }
    }

    /**
     * @return iterable<string, array{string, array<string, string>, string}>
     */
    public static function examples(): iterable
    {
        $docs = dirname(__DIR__) . '/docs';
        foreach (['languages/php', 'languages/js', 'languages/ts', 'languages/css', 'languages/twig', 'text-and-lines'] as $page) {
            $markdown = file_get_contents($docs . '/' . $page . '.md');
            if (false === $markdown) {
                throw new \RuntimeException('Cannot read documentation page: ' . $page);
            }
            preg_match_all(
                '/\*\*Source: `([^`]+)`\*\*\s+```[^\n]*\n(.*?)\n```|\*\*Selection\*\*\s+```php[^\n]*\n(.*?)\n```\s+\*\*Result\*\*\s+```[^\n]*\n(.*?)\n```/s',
                $markdown,
                $matches,
                PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL,
            );
            $files = [];
            $count = 0;
            foreach ($matches as $match) {
                if (null !== $match[1]) {
                    $files[$match[1]] = (string) $match[2];
                    continue;
                }
                yield $page . ' selection ' . ++$count => [(string) $match[3], $files, (string) $match[4]];
            }
            if (0 === $count) {
                throw new \RuntimeException('No verified selections in documentation page: ' . $page);
            }
        }
        foreach (['installation', 'getting-started', 'text-and-lines'] as $page) {
            $markdown = file_get_contents($docs . '/' . $page . '.md');
            if (false === $markdown
                || !preg_match('/```php\n(<\?php.*?)\n```/s', $markdown, $code)
                || !preg_match('/```text\n(.*?)\n```/s', $markdown, $expected)
            ) {
                throw new \RuntimeException('Missing standalone example or result: ' . $page);
            }
            yield $page . ' standalone' => [$code[1], [], $expected[1] . "\n"];
        }
    }
}
