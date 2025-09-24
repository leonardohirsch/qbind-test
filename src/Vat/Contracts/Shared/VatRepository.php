<?php
declare(strict_types=1);

namespace Vat\Contracts\Shared;

use Vat\Enums\Shared\VatStatus;
use Vat\Enums\Shared\InputSource;

interface VatRepository
{
    /**
     * @param array{
     *   input_value:string,
     *   final_value: ?string,
     *   status: string,
     *   corrections: string[],
     *   error_code: ?string,
     *   source: InputSource,
     *   created_at: string
     * } $record
     */
    public function insert(array $record): void;

    public function findByStatus(VatStatus $status): array;
}