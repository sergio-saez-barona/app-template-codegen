<?php
/**
 * This file is part of ssaezba/app-template-codegen.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026-2027 Sergio Sáez
 * @license MIT
 */

namespace MyApp\App;

use Ssaezba\AppSupport\Console\Terminal;
use Ssaezba\AppSupport\Support\Facades\Facade;

class Console extends \Ssaezba\AppSupport\Console\Console
{
    /**
     * The facades keep the services they resolved for the previous application. The language supports of
     * php-fast-code register themselves when they are resolved and fail if they are registered twice, so a
     * second Console in the same process (the tests create one for each test) starts from a clean state.
     */
    public function __construct(string $basePath)
    {
        Facade::clearResolvedInstances();
        parent::__construct($basePath);
    }

    /**
     * Prints the logo of the application: the text of resources/logo.txt
     */
    public function showLogo()
    {
        $file = $this->getBasePath() . '/resources/logo.txt';
        $logo = is_file($file) ? rtrim(file_get_contents($file)) : 'my-app';
        Terminal::color(Terminal::Blue);
        echo $logo;
        Terminal::reset();
        echo "\n";
    }
}
