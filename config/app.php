<?php
return [
    /**
     *--------------------------------------------------------------------------
     * Application Info
     *--------------------------------------------------------------------------
     *
     * These values are used when the application needs to show information
     * about itself.
     *
     */
    'info' => [
        // Name
        'name' => 'my-app',
        // Version
        'version' => '0.4.0',
        // Date
        'date' => '2026-12-31',
        // Short description
        'brief' => 'A command line application built with ssaezba/app-support.',
        // List authors
        'authors' => [
            'Your Name',
        ],
    ],
    /**
     *--------------------------------------------------------------------------
     * Logging Configuration
     *--------------------------------------------------------------------------
     */
    'log_level' => \Psr\Log\LogLevel::INFO,
    /**
     *--------------------------------------------------------------------------
     * Singleton Class Aliases (lazy, shared)
     *--------------------------------------------------------------------------
     */
    'singletons' => [
    ],
    /**
     *--------------------------------------------------------------------------
     * Class Aliases (lazy, not shared)
     *--------------------------------------------------------------------------
     */
    'classes' => [
    ],
    /**
     *--------------------------------------------------------------------------
     * Interface Aliases
     *--------------------------------------------------------------------------
     */
    'aliases' => [
    ],
    /**
     *--------------------------------------------------------------------------
     * Autoloaded Service Providers
     *--------------------------------------------------------------------------
     */
    'providers' => [
        \Ssaezba\PhpFastCode\Contracts\CodeInterface::class => \Ssaezba\PhpFastCode\CodeManager::class,
        "code.c" => \Ssaezba\PhpFastCode\C\CLangSupport::class,
        "code.php" => \Ssaezba\PhpFastCode\Php\PhpLangSupport::class,
        "code.cpp" => \Ssaezba\PhpFastCode\Cpp\CppLangSupport::class,
    ],
];
