<?php
declare(strict_types=1);

namespace Vat\Enums\Shared;

enum InputSource: string
{
    case CSV = 'csv';
    case MANUAL = 'manual';
}