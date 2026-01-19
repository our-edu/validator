<?php

namespace Ouredu\NationalIdValidator\Validators;

abstract class BaseValidator
{
    protected string $errorMessage = 'Invalid national ID';
    protected ?string $pattern = null;

    abstract public function validate(string $nationalId): bool;
    
    abstract public function country(): string;

    public function errorMessage(): string
    {
        return $this->errorMessage;
    }

    protected function sanitize(string $nationalId): string
    {
        return preg_replace('/[^0-9]/', '', $nationalId);
    }

    protected function matchesPattern(string $nationalId): bool
    {
        if ($this->pattern === null) {
            return true;
        }

        return preg_match($this->pattern, $nationalId) === 1;
    }
}
