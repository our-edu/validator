<?php

namespace Ouredu\NationalIdValidator\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Ouredu\NationalIdValidator\Facades\NationalIdValidator;

class NationalId implements ValidationRule
{
    public function __construct(protected string $country)
    {
    }

    public static function for(string $country): self
    {
        return new self($country);
    }

    public static function egypt(): self
    {
        return new self('egypt');
    }

    public static function saudi(): self
    {
        return new self('saudi');
    }

    public static function uae(): self
    {
        return new self('uae');
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value) || !NationalIdValidator::validate($value, $this->country)) {
            $fail(NationalIdValidator::errorMessage($this->country));
        }
    }
}
