<?php

namespace Ouredu\NationalIdValidator;

use Ouredu\NationalIdValidator\Validators\BaseValidator;

class NationalIdValidatorManager
{
    protected array $validators = [];

    public function add(BaseValidator $validator): void
    {
        $this->validators[$validator->country()] = $validator;
    }

    public function validate(string $nationalId, string $country): bool
    {
        $validator = $this->get($country);
        return $validator && $validator->validate($nationalId);
    }

    public function errorMessage(string $country): string
    {
        $validator = $this->get($country);
        return $validator ? $validator->errorMessage() : 'Invalid national ID';
    }

    public function get(string $country): ?BaseValidator
    {
        $country = strtolower($country);
        return $this->validators[$country] ?? null;
    }

    public function countries(): array
    {
        return array_keys($this->validators);
    }
}
