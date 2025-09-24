<?php
declare(strict_types=1);

namespace Vat\Enums\Shared;

use Vat\Contracts\Shared\ValidationError;

enum GenericError: string implements ValidationError
{
    case EMPTY_INPUT = 'empty_input';
    case NON_DIGIT_CHARS = 'non_digit_chars';

    public function message(): string
    {
        return match ($this) {
            self::EMPTY_INPUT => _('Value is empty.'),
            self::NON_DIGIT_CHARS => _('Non-digit characters found.'),
        };
    }

    public function code(): string
    {
        return $this->value;
    }
}