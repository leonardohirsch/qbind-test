<?php
declare(strict_types=1);

namespace Vat\Enums\Shared;

enum VatStatus: string
{
    case VALID = 'valid';
    case CORRECTED = 'corrected';
    case INVALID = 'invalid';
}