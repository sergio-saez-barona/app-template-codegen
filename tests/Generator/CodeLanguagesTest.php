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
use PHPUnit\Framework\TestCase;
use Psr\Log\LogLevel;
use Ssaezba\AppSupport\Support\Facades\Log;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\Code;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

/**
 * The languages of php-fast-code that config/app.php registers: PHP (used by the example generator) and C++
 */
final class CodeLanguagesTest extends TestCase
{
    private string $output;

    protected function setUp(): void
    {
        $this->output = sys_get_temp_dir() . '/code-languages-' . uniqid();
        mkdir($this->output);
        new Console(realpath(__DIR__ . '/../..'));
        Log::setLevel(LogLevel::ERROR);
    }

    protected function tearDown(): void
    {
        foreach (glob("{$this->output}/*") ?: [] as $file) {
            unlink($file);
        }
        rmdir($this->output);
    }

    public function testCppHeaderIsGenerated(): void
    {
        Code::setCurrentLanguage("c++");
        Buffer::setTabSize(4);
        $root = CodeFactory::create("directory", $this->output);
        $file = $root->addHfile("greeter", "hpp");
        $class = $file->at("types")->addNamespace("Demo")->addClass("Greeter");
        $class->at("methods.public")->addMethod("count", true)->setReturn("int");
        $root->dump();

        $header = file_get_contents("{$this->output}/greeter.hpp");
        self::assertStringContainsString('#ifndef GREETER_HPP', $header);
        self::assertStringContainsString('namespace Demo {', $header);
        self::assertStringContainsString('class Greeter {', $header);
        self::assertStringContainsString('int count ()', $header);
    }
}
