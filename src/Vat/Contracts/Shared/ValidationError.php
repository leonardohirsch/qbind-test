<?php
declare(strict_types=1);

namespace Vat\Contracts\Shared;

interface ValidationError
{
    public function code(): string;

    public function message(): string;
}
