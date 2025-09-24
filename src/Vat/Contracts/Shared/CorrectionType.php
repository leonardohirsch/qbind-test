<?php
declare(strict_types=1);

namespace Vat\Contracts\Shared;

interface CorrectionType
{
    public function code(): string;

    public function message(): string;
}