<?php
declare(strict_types=1);

namespace Vat\Services\Shared;

use Vat\Contracts\Shared\Corrector;
use Vat\Enums\Shared\GenericCorrection;

final class BaseCorrector implements Corrector
{
    public function normalize(string $raw_input): array
    {
        $corrections = [];
        $final_value = $raw_input;

        $trim_value = trim($final_value);
        if ($trim_value !== $final_value) {
            $corrections[] = GenericCorrection::TRIMMED;
            $final_value = $trim_value;
        }

        $uppercase_value = strtoupper($final_value);
        if ($uppercase_value !== $final_value) {
            $corrections[] = GenericCorrection::UPPERCASED;
            $final_value = $uppercase_value;
        }

        $no_spaces_value = str_replace(' ', '', $final_value);
        if ($no_spaces_value !== $final_value) {
            $corrections[] = GenericCorrection::REMOVED_SPACES;
            $final_value = $no_spaces_value;
        }

        $no_hyphens_value = str_replace('-', '', $final_value);
        if ($no_hyphens_value !== $final_value) {
            $corrections[] = GenericCorrection::REMOVED_HYPHENS;
            $final_value = $no_hyphens_value;
        }

        return ['value' => $final_value, 'corrections' => $corrections];
    }
}
