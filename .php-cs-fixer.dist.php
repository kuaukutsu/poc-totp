<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use PhpCsFixer\Runner\Parallel\ParallelConfigFactory;

$config = (new Config())
    ->setFinder(
        Finder::create()
            ->in(__DIR__ . '/src')
            ->in(__DIR__ . '/tests')
            ->append([
                __FILE__,
            ]),
    )
    ->setRiskyAllowed(true)
    ->setRules(
        [
            '@PHP8x3Migration' => true,
            '@PHP8x3Migration:risky' => true,
            '@PhpCsFixer' => true,
            '@PhpCsFixer:risky' => true,
            '@PER-CS2x0' => true,
            '@PER-CS2x0:risky' => true,
            'strict_param' => true,
            'declare_strict_types' => true,
            'no_unused_imports' => true,
            'global_namespace_import' => false,
            'blank_line_before_statement' => [
                'statements' => [
                    'continue',
                    'declare',
                    'default',
                    'return',
                    'throw',
                    'try',
                    'while',
                ],
            ],
            'blank_line_between_import_groups' => false,
            'concat_space' => ['spacing' => 'one'],
            'date_time_immutable' => true,
            'final_class' => true,
            'final_public_method_for_abstract_class' => true,
            'method_chaining_indentation' => false,
            'multiline_whitespace_before_semicolons' => ['strategy' => 'no_multi_line'],
            'array_syntax' => ['syntax' => 'short'],
            'php_unit_internal_class' => false,
            'php_unit_strict' => false,
            'php_unit_test_case_static_method_calls' => ['call_type' => 'self'],
            'php_unit_test_class_requires_covers' => false,
            'phpdoc_add_missing_param_annotation' => false,
            'phpdoc_align' => false,
            'phpdoc_separation' => false,
            'phpdoc_to_comment' => false,
            'phpdoc_types_order' => false,
            'return_assignment' => false,
            'static_lambda' => true,
            'trailing_comma_in_multiline' => [
                'after_heredoc' => true,
                'elements' => ['arguments', 'array_destructuring', 'arrays', 'match', 'parameters'],
            ],
            'native_function_invocation' => false,
            'yoda_style' => ['equal' => false, 'identical' => false, 'less_and_greater' => false],
        ],
    )
    ->setParallelConfig(ParallelConfigFactory::detect())
    ->setCacheFile(__DIR__ . '/runtime/' . basename(__FILE__) . '.cache');

return $config;
