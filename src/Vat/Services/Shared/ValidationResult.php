<?php
declare(strict_types=1);

namespace Vat\Services\Shared;

use Vat\Enums\Shared\VatStatus;
use Vat\Contracts\Shared\CorrectionType;
use Vat\Contracts\Shared\ValidationError;

final class ValidationResult
{
    /**
     * @param CorrectionType[] $corrections
     */
    public function __construct(
        public VatStatus $status,
        public ?string $finalValue = null,
        public array $corrections = [],
        public ?ValidationError $error = null
    ) {
    }
}
