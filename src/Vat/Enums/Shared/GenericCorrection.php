<?php
declare(strict_types=1);

namespace Vat\Enums\Shared;

use Vat\Contracts\Shared\CorrectionType;

enum GenericCorrection: string implements CorrectionType
{
    case TRIMMED = 'trimmed';
    case UPPERCASED = 'uppercased';
    case REMOVED_SPACES = 'removed_spaces';
    case REMOVED_HYPHENS = 'removed_hyphens';

    public function label(): string
    {
        return match ($this) {
            self::TRIMMED => _('Trimmed'),
            self::UPPERCASED => _('Uppercased'),
            self::REMOVED_SPACES => _('Removed spaces'),
            self::REMOVED_HYPHENS => _('Removed hyphens'),
        };
    }

    public function code(): string
    {
        return $this->value;
    }

    public function message(): string
    {
        return $this->label();
    }
}
