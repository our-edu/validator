<?php

namespace Ouredu\NationalIdValidator\Validators;

class UAEValidator extends BaseValidator
{
    protected string $errorMessage = 'Invalid UAE National ID. Must be 15 digits starting with 784.';
    
    // Pattern: Country code (784) + Year (19xx or 20xx) + Sequence (7 digits) + Check digit
    protected ?string $pattern = '/^784(19|20)\d{10}$/';

    public function country(): string
    {
        return 'uae';
    }

    public function validate(string $nationalId): bool
    {
        $nationalId = $this->sanitize($nationalId);

        // Validate pattern
        if (!$this->matchesPattern($nationalId)) {
            return false;
        }

        // Extract and validate year using regex
        if (preg_match('/^784(\d{4})/', $nationalId, $matches)) {
            $year = (int) $matches[1];
            $currentYear = (int) date('Y');
            
            if ($year < 1900 || $year > $currentYear) {
                return false;
            }
        }

        // Validate using Luhn algorithm
        return $this->validateLuhn($nationalId);
    }

    private function validateLuhn(string $number): bool
    {
        $sum = 0;
        $length = strlen($number);
        $parity = $length % 2;

        for ($i = 0; $i < $length; $i++) {
            $digit = (int) $number[$i];

            if ($i % 2 === $parity) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
        }

        return $sum % 10 === 0;
    }
}
