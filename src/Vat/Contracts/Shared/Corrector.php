<?php
declare(strict_types=1);

namespace Vat\Contracts\Shared;

use Vat\Contracts\Shared\CorrectionType;

interface Corrector
{
    /**
     * @param string $raw_input
     * @return array{value:string, corrections:CorrectionType[]}
     */
    public function normalize(string $raw_input): array;
}