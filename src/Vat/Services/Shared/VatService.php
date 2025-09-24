<?php
declare(strict_types=1);

namespace Vat\Services\Shared;

use Vat\Contracts\Shared\Corrector;
use Vat\Contracts\Shared\Validator;
use Vat\Contracts\Shared\VatRepository;
use Vat\Enums\Shared\InputSource;
use Vat\Enums\Shared\VatStatus;

final class VatService
{
    public function __construct(
        private Corrector $corrector,
        private Validator $validator,
        private VatRepository $repository
    ) {
    }

    public function process(string $input_value, InputSource $source = InputSource::MANUAL): ValidationResult
    {
        $correction_result = $this->corrector->normalize($input_value);

        $validation_result = $this->validator->validate($correction_result['value']);

        $validation_status = $validation_result->status;

        $final_value = $validation_result->finalValue;

        if ($validation_result->status === VatStatus::VALID && count($correction_result['corrections']) > 0) {
            $validation_status = VatStatus::CORRECTED;
        }

        $all_corrections = array_merge($correction_result['corrections'], $validation_result->corrections);
        $all_corrections_codes = array_map(fn($correction) => $correction->code(), $all_corrections);

        $this->repository->insert([
            'input_value' => $input_value,
            'final_value' => $final_value,
            'status' => $validation_status->value,
            'corrections' => $all_corrections_codes,
            'error_code' => $validation_result->error?->code(),
            'source' => $source->value,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return new ValidationResult($validation_status, $final_value, $all_corrections, $validation_result->error);
    }
}
