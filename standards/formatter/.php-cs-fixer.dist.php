<?php

$header = <<<'EOF'
This file is part of the LSP API and Panels projects

Copyright (c) >= 2023 LSP

file that was distributed with this source code.

Feel free to edit as you please, and have fun.
Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns

@CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
EOF;

$finder = PhpCsFixer\Finder::create()
    ->ignoreDotFiles(false)
    ->ignoreVCSIgnored(true)
    ->exclude(['dev-tools/phpstan', 'tests/Fixtures'])
    ->in(__DIR__.'/../../vendor/friendsofphp/php-cs-fixer/src')
;

$config = new PhpCsFixer\Config();
$config
    ->setRiskyAllowed(true)
    ->setRules([
        '@PHP74Migration'                  => true,
        '@PHP74Migration:risky'            => true,
        '@PHPUnit100Migration:risky'       => true,
        '@PHP82Migration'                  => true,
        '@PHP80Migration:risky'            => true,
        '@PhpCsFixer'                      => true,
        '@PhpCsFixer:risky'                => true,
        '@DoctrineAnnotation'              => true,
        'general_phpdoc_annotation_remove' => ['annotations' => ['expectedDeprecation']], // one should use PHPUnit built-in method instead
        'header_comment'   => ['header' => $header],
        'heredoc_indentation'              => false, // TODO switch on when # of PR's is lower
        'modernize_strpos' => true, // needs PHP 8+ or polyfill
        'no_useless_concat_operator' => false, // TODO switch back on when the `src/Console/Application.php` no longer needs the concat
        'use_arrow_functions' => false, // TODO switch on when # of PR's is lower
        'list_syntax' => ['syntax' => 'long'],
        'array_syntax'                     => ['syntax' => 'short'],
        'array_indentation'                => true,
        'concat_space'                     => [
            'spacing' => 'one',
        ],
        'binary_operator_spaces'           => [
            'default' => 'align',
        ],
        'modernize_types_casting'          => true,
        'declare_equal_normalize'          => [
            'space' => 'single',
        ],
    ])
    ->setFinder($finder)
;

return $config;
