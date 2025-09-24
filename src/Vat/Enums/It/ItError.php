<?php
declare(strict_types=1);

namespace Vat\Enums\It;

use Vat\Contracts\Shared\ValidationError;

enum ItError: string implements ValidationError
{
    case MUST_START_WITH_IT = 'must_start_with_it';
    case MUST_HAVE_11_DIGITS = 'must_have_11_digits';
    case NOT_IT_NOR_11_DIGITS = 'not_it_nor_11_digits';

    public function message(): string
    {
        return match ($this) {
            self::MUST_START_WITH_IT => _('Must start with IT.'),
            self::MUST_HAVE_11_DIGITS => _('Must have exactly 11 digits after IT.'),
            self::NOT_IT_NOR_11_DIGITS => _('Does not start with IT nor has exactly 11 digits.'),
        };
    }

    public function code(): string
    {
        return $this->value;
    }
}