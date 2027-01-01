<?php
/**
 * This file is part of ssaezba/app-template-codegen.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026-2027 Sergio Sáez
 * @license MIT
 */

namespace MyApp\App\Commands;

use MyApp\Generator\TasksGenerator;
use MyApp\Input\TaskLoader;
use Ssaezba\AppSupport\Console\Argument;
use Ssaezba\AppSupport\Console\Command;
use Ssaezba\ParserSupport\ParseError;

class GenerateCommand extends Command
{
    public function __construct()
    {
        parent::__construct();
        $this->setName("generate");
        $this->setDescription("Generates a PHP class and a Markdown checklist for each task list of a file");
        $this->setUsage("generate [options] <file>");
    }

    public function boot(): void
    {
        $this->loadOptions([
            'o|output' => [
                'description' => 'Output directory',
                'default' => 'generated',
                'label' => 'dir',
            ],
        ]);
        $this->addArgument(new Argument("file", "File with the task lists", true));
    }

    public function execute(): void
    {
        try {
            $board = (new TaskLoader())->load($this->getActualArguments()[0]);
        } catch (ParseError $error) {
            fwrite(STDERR, $error->getMessage() . "\n");
            exit(1);
        }
        $files = (new TasksGenerator())->generate($board, $this->config->get("output"));
        foreach ($files as $file) {
            echo "$file\n";
        }
    }
}
