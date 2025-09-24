<?php
declare(strict_types=1);

namespace Vat\Contracts\Shared;

use Vat\Services\Shared\ValidationResult;

interface Validator
{
    public function validate(string $corrected): ValidationResult;
}