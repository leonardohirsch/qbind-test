<?php
declare(strict_types=1);

namespace Vat\Services\Shared;

use Vat\Contracts\Shared\CodeCatalog;
use Vat\Contracts\Shared\CorrectionType;
use Vat\Contracts\Shared\ValidationError;

final class MemoryCodeCatalog implements CodeCatalog
{
    /** @var array<string, CorrectionType> */
    private array $corrections = [];
    /** @var array<string, ValidationError> */
    private array $errors = [];

    /**
     * @param class-string<CorrectionType>[]   $correctionEnums
     * @param class-string<ValidationError>[]  $errorEnums
     */
    public function __construct(array $correctionEnums, array $errorEnums)
    {
        foreach ($correctionEnums as $enumClass) {
            foreach ($enumClass::cases() as $case) {

                $this->corrections[$case->code()] = $case;
            }
        }
        foreach ($errorEnums as $enumClass) {
            foreach ($enumClass::cases() as $case) {
                $this->errors[$case->code()] = $case;
            }
        }
    }

    public function corrections(): array
    {
        return $this->corrections;
    }
    public function correction(string $code): ?CorrectionType
    {
        return $this->corrections[$code] ?? null;
    }

    public function errors(): array
    {
        return $this->errors;
    }
    public function error(string $code): ?ValidationError
    {
        return $this->errors[$code] ?? null;
    }
}