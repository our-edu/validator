<?php

namespace Ouredu\NationalIdValidator\Validators;

class SaudiValidator extends BaseValidator
{
    protected string $errorMessage = 'Invalid Saudi National ID. Must be 10 digits starting with 1 or 2.';
    
    // Pattern: Type (1 or 2) + 8 digits + Check digit
    protected ?string $pattern = '/^[12]\d{9}$/';

    public function country(): string
    {
        return 'saudi';
    }

    public function validate(string $nationalId): bool
    {
        $nationalId = $this->sanitize($nationalId);

        // Validate pattern
        if (!$this->matchesPattern($nationalId)) {
            return false;
        }

        // Validate checksum using Luhn algorithm
        return $this->validateChecksum($nationalId);
    }

    private function validateChecksum(string $nationalId): bool
    {
        $sum = 0;
        
        for ($i = 0; $i < 10; $i++) {
            $digit = (int) $nationalId[$i];
            
            if ($i % 2 === 0) {
                $doubled = $digit * 2;
                $sum += ($doubled > 9) ? ($doubled - 9) : $doubled;
            } else {
                $sum += $digit;
            }
        }

        return $sum % 10 === 0;
    }
}
