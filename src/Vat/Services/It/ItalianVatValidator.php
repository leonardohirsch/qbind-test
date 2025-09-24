<?php
declare(strict_types=1);

namespace Vat\Services\It;

use Vat\Contracts\Shared\Validator;
use Vat\Services\Shared\ValidationResult;
use Vat\Enums\Shared\VatStatus;
use Vat\Enums\It\ItError;
use Vat\Enums\It\ItCorrection;
use Vat\Enums\Shared\GenericError;

final class ItalianVatValidator implements Validator
{
    public const VAT_PREFIX = 'IT';
    public const DIGITS_LENGTH = 11;

    public function validate(string $input_value): ValidationResult
    {

        if ($input_value === '') {
            return new ValidationResult(status: VatStatus::INVALID, error: GenericError::EMPTY_INPUT);
        }

        if (str_starts_with($input_value, self::VAT_PREFIX)) {
            $digits = substr($input_value, 2);
            if (!ctype_digit($digits)) {
                return new ValidationResult(status: VatStatus::INVALID, error: GenericError::NON_DIGIT_CHARS);
            }
            if (strlen($digits) !== self::DIGITS_LENGTH) {
                return new ValidationResult(status: VatStatus::INVALID, error: ItError::MUST_HAVE_11_DIGITS);
            }
            return new ValidationResult(status: VatStatus::VALID, finalValue: $input_value);
        }

        if (ctype_digit($input_value) && strlen($input_value) === self::DIGITS_LENGTH) {
            return new ValidationResult(
                status: VatStatus::CORRECTED,
                finalValue: self::VAT_PREFIX . $input_value,
                corrections: [ItCorrection::ADDED_PREFIX_IT]
            );
        }

        return new ValidationResult(status: VatStatus::INVALID, error: ItError::NOT_IT_NOR_11_DIGITS);
    }
}
