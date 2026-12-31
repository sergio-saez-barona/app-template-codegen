# Notes for the author of the template

This is the code generation layer. It extends `ssaezba/app-template-cli`, `ssaezba/app-template-model` and
`ssaezba/app-template-dsl` (`extra.app-template.layers`, in that order) and the `setup.php` of the cli template does the work
(`@php vendor/ssaezba/app-template-cli/setup.php`); see the notes in its `.template/README.md`.
This directory is removed by `setup.php`.

* Own files win: `composer.json`, `config/app.php` (complete: the `'info'` block plus the php-fast-code providers),
  `config/console.php` (hello, tasks, parse, check, generate), `app/Console.php` (clears the facades, see below),
  `README.md`, `LICENSE`, `.gitignore`, `phpunit.xml.dist`, `src/Generator/*`, `app/Commands/GenerateCommand.php` and
  `tests/Generator/*`. Model, grammar, parser, `spec/Makefile`, `TaskLoader`, examples and the lower tests are inherited
  and not repeated.
* `app/Console.php` calls `Facade::clearResolvedInstances()` before the parent constructor: a second `Console` in
  the same process (every test creates one) would register the php-fast-code language supports twice and fail with
  "Support for language 'c' already registered!".
* `TasksGenerator` needs an absolute output path (php-fast-code does `chdir`), and the tests generate into a
  temporary directory.
* The generated PHP class has no file header comment; `php-file-header` skips the output directory only because it is
  not in the project. Do not commit generated output.
* Do not commit path repositories in `composer.json`. For development use `tools/dev-install.sh app-template-codegen`;
  it copies the files of the lower layers into the checkout and excludes them from git. The lower layer wins there:
  copy `spec/model/tasks.cdml`, `spec/Makefile`, `src/Model/*` and `tests/Model/OperationsTest.php` from
  `app-template-dsl` over the model ones before running `composer generate`, and make sure `.git/info/exclude` does not list your own files.
