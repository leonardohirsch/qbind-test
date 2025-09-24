<?php
declare(strict_types=1);

namespace Vat\Contracts\Shared;

interface CodeCatalog
{
    /** @return array<string, CorrectionType> */
    public function corrections(): array;

    public function correction(string $code): ?CorrectionType;

    /** @return array<string, ValidationError> */
    public function errors(): array;

    public function error(string $code): ?ValidationError;
}