<?php
/**
 * This file is part of ssaezba/app-template-codegen.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026-2027 Sergio Sáez
 * @license MIT
 */

namespace MyApp\Tests\Generator;

use MyApp\App\Console;
use MyApp\Generator\TasksGenerator;
use MyApp\Input\TaskLoader;
use PHPUnit\Framework\TestCase;
use Psr\Log\LogLevel;
use Ssaezba\AppSupport\Support\Facades\Log;

final class TasksGeneratorTest extends TestCase
{
    private string $root;
    private string $output;

    protected function setUp(): void
    {
        $this->root = realpath(__DIR__ . '/../..');
        $this->output = sys_get_temp_dir() . '/tasks-generator-' . uniqid();
        // php-fast-code uses the facades of app-support: an application container is required
        new Console($this->root);
        Log::setLevel(LogLevel::ERROR);
    }

    protected function tearDown(): void
    {
        foreach (glob("{$this->output}/*") ?: [] as $file) {
            unlink($file);
        }
        if (is_dir($this->output)) {
            rmdir($this->output);
        }
    }

    private function generate(): array
    {
        $board = (new TaskLoader())->load("{$this->root}/examples/valid.tasks");
        return (new TasksGenerator())->generate($board, $this->output);
    }

    public function testWritesAPhpClassAndAMarkdownFileForEachList(): void
    {
        $files = $this->generate();
        $this->assertCount(4, $files);
        foreach (['ShoppingTasks.php', 'WorkTasks.php', 'shopping.md', 'work.md'] as $name) {
            $this->assertFileExists("{$this->output}/$name");
        }
    }

    public function testGeneratesThePhpClass(): void
    {
        $this->generate();
        $text = file_get_contents("{$this->output}/ShoppingTasks.php");
        $this->assertStringContainsString('namespace MyApp\Generated;', $text);
        $this->assertStringContainsString('final class ShoppingTasks', $text);
        $this->assertStringContainsString("const Titles = ['Buy milk', 'Pay rent', 'Water the plants'];", $text);
        $this->assertStringContainsString("const Pending = ['Buy milk', 'Water the plants'];", $text);
        $this->assertStringContainsString('public static function pending(): array', $text);
        $this->assertSame(0, $this->lint("{$this->output}/ShoppingTasks.php"));
        require_once "{$this->output}/ShoppingTasks.php";
        $this->assertSame(['Buy milk', 'Water the plants'], \MyApp\Generated\ShoppingTasks::pending());
    }

    public function testGeneratesTheMarkdownChecklist(): void
    {
        $this->generate();
        $this->assertSame(
            "# shopping\n\n- [ ] Buy milk (urgent)\n- [x] Pay rent\n- [ ] Water the plants\n",
            file_get_contents("{$this->output}/shopping.md")
        );
        $this->assertSame("# work\n\n- [ ] Write the report\n", file_get_contents("{$this->output}/work.md"));
    }

    private function lint(string $file): int
    {
        exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($file) . ' 2>&1', $lines, $status);
        return $status;
    }
}
