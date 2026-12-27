<?php
/**
 * This file is part of ssaezba/codegen-app-template.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026 Sergio Sáez
 * @license MIT
 */

namespace MyApp\App\Commands;

use MyApp\Generator\TasksGenerator;
use MyApp\Input\TaskLoader;
use Ssaezba\AppSupport\Console\Argument;
use Ssaezba\AppSupport\Console\Command;
use Ssaezba\AppSupport\Console\Value;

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
        $output = new Value("output", "o");
        $output->setDescription("Output directory");
        $output->setLabel("dir");
        $output->setDefault("generated");
        $this->options->addOption($output);
        $this->setOptionList($this->options);
        $this->addArgument(new Argument("file", "File with the task lists", true));
    }

    public function execute(): void
    {
        $board = (new TaskLoader())->load($this->getActualArguments()[0]);
        $files = (new TasksGenerator())->generate($board, $this->config->get("output"));
        foreach ($files as $file) {
            echo "$file\n";
        }
    }
}
