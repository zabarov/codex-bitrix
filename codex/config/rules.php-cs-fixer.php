<?php

$root = dirname(__DIR__, 2);

$finder = PhpCsFixer\Finder::create()
    ->in([$root . '/local/components', $root . '/local/modules'])
    ->exclude(['vendor', 'bitrix', 'codex', 'upload']);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PSR12' => true,
        'array_syntax' => ['syntax' => 'short'],
        'no_unused_imports' => true,
        'single_quote' => true,
        'blank_line_before_statement' => true,
        'no_trailing_whitespace' => true,
        'no_whitespace_in_blank_line' => true,
        'ordered_imports' => true,
        'phpdoc_align' => ['align' => 'left'],
        'phpdoc_no_useless_inheritdoc' => true,
    ])
    ->setFinder($finder);
