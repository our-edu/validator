<?php

namespace Ouredu\NationalIdValidator\Validators;

class EgyptValidator extends BaseValidator
{
    protected string $errorMessage = 'Invalid Egyptian National ID. Must be 14 digits.';
    
    // Pattern: Century (2-3) + YY + MM (01-12) + DD (01-31) + Governorate (2 digits) + Sequence (4 digits) + Check digit
    protected ?string $pattern = '/^[23]\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])\d{6}$/';

    public function country(): string
    {
        return 'egypt';
    }

    public function validate(string $nationalId): bool
    {
        $nationalId = $this->sanitize($nationalId);

        // Quick regex check first
        if (!$this->matchesPattern($nationalId)) {
            return false;
        }

        // Extract components using regex
        if (!preg_match('/^([23])(\d{2})(\d{2})(\d{2})(\d{2})(\d{4})(\d)$/', $nationalId, $matches)) {
            return false;
        }

        [, $century, $year, $month, $day, $governorate, $sequence, $checkDigit] = $matches;

        // Validate date
        $fullYear = ($century === '2' ? '19' : '20') . $year;
        if (!checkdate((int) $month, (int) $day, (int) $fullYear)) {
            return false;
        }

        // Validate governorate code using regex
        return preg_match('/^(0[1-4]|1[1-9]|2[1-9]|3[1-5]|88)$/', $governorate) === 1;
    }
}
