<?php
declare(strict_types=1);

namespace Vat\Enums\It;

use Vat\Contracts\Shared\CorrectionType;

enum ItCorrection: string implements CorrectionType
{
    case ADDED_PREFIX_IT = 'added_prefix_it';

    public function label(): string
    {
        return match ($this) {
            self::ADDED_PREFIX_IT => _('Added IT prefix'),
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
