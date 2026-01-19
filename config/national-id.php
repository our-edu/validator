<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Custom Validators
    |--------------------------------------------------------------------------
    |
    | Add your custom validator classes here. They must extend BaseValidator.
    | Example: \App\Validators\JordanValidator::class
    |
    */
    'validators' => [
        // Add custom validators here
    ],

    /*
    |--------------------------------------------------------------------------
    | Validation Patterns
    |--------------------------------------------------------------------------
    |
    | Regex patterns for quick validation checks.
    |
    */
    'patterns' => [
        'egypt' => '/^[23]\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])\d{6}$/',
        'saudi' => '/^[12]\d{9}$/',
        'uae' => '/^784(19|20)\d{10}$/',
    ],
];
