<?php

namespace Ouredu\NationalIdValidator\Contracts;

interface ValidatorInterface
{
    public function validate(string $nationalId): bool;
    public function getCountryCode(): string;
    public function getErrorMessage(): string;
}
