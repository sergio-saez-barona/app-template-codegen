<?php
/**
 * This file is part of ssaezba/app-template-codegen.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026-2027 Sergio Sáez
 * @license MIT
 */

namespace MyApp\Generator;

use MyApp\Model\Board;
use MyApp\Model\TaskList;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\Code;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

/**
 * Generates code from a board of task lists: for each list, a PHP class '<Name>Tasks' with the titles of its
 * tasks and a method that returns the pending ones (written with php-fast-code), and a Markdown checklist
 * '<name>.md' (plain text).
 */
class TasksGenerator
{
    public const Namespace = 'MyApp\Generated';

    /**
     * Writes the files of the board in the directory (created if needed)
     *
     * @return string[] paths of the written files
     */
    public function generate(Board $board, string $directory): array
    {
        if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
            throw new \RuntimeException("Cannot create the directory '$directory'");
        }
        // php-fast-code changes the working directory while it writes: it needs an absolute path
        $directory = realpath($directory);
        $files = [];
        Code::setCurrentLanguage("php");
        Buffer::setTabSize(4);
        $root = CodeFactory::create("directory", $directory);
        foreach ($board->getLists() as $list) {
            $name = self::className($list);
            $this->addPhpClass($root, $name, $list);
            $files[] = "$directory/$name.php";
        }
        $root->dump();
        foreach ($board->getLists() as $list) {
            $markdown = "$directory/{$list->getName()}.md";
            file_put_contents($markdown, $this->markdown($list));
            $files[] = $markdown;
        }
        return $files;
    }

    /**
     * Name of the generated class: 'shopping' gives 'ShoppingTasks', 'to-do' gives 'ToDoTasks'
     */
    public static function className(TaskList $list): string
    {
        $words = preg_split('/[^A-Za-z0-9]+/', $list->getName(), -1, PREG_SPLIT_NO_EMPTY);
        return implode('', array_map('ucfirst', $words)) . 'Tasks';
    }

    private function addPhpClass($root, string $name, TaskList $list): void
    {
        $file = $root->addFile($name, self::Namespace);
        $class = $file->addClass($name);
        $class->setFinal(true);
        $titles = [];
        $pending = [];
        foreach ($list->getTasks() as $task) {
            $titles[] = var_export($task->getTitle(), true);
            if (!$task->isDone()) {
                $pending[] = var_export($task->getTitle(), true);
            }
        }
        $class->at("constants")->addConst("Titles", "[" . implode(", ", $titles) . "]");
        $class->at("constants")->addConst("Pending", "[" . implode(", ", $pending) . "]");
        $method = $class->addMethod("pending");
        $method->setVisibility("public");
        $method->setStatic(true);
        $method->setReturn("array");
        $method->addText('return self::Pending;');
    }

    private function markdown(TaskList $list): string
    {
        $text = "# {$list->getName()}\n\n";
        foreach ($list->getTasks() as $task) {
            $text .= sprintf("- [%s] %s%s\n", $task->isDone() ? "x" : " ", $task->getTitle(),
                $task->isUrgent() ? " (urgent)" : "");
        }
        return $text;
    }
}
