<?php
declare(strict_types=1);

namespace Vat\Services\Shared;

use Vat\Contracts\Shared\CodeCatalog;

final class VatPresenter
{
    /**
     * @param array<string,mixed> $record
     * @param CodeCatalog $catalog
     * @return array{
     *   id:int,
     *   input:string,
     *   final:?string,
     *   corrections:string[],
     *   error:?string,
     *   created_at:string
     * }
     */
    public static function fromRecord(array $record, CodeCatalog $catalog): array
    {
        try {
            $record_codes = json_decode($record['corrections'] ?? '[]', true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            $record_codes = [];
        }
        $correction_msgs = [];
        foreach ($record_codes as $record_code) {
            $code = $catalog->correction((string) $record_code);
            $correction_msgs[] = $code ? $code->message() : (string) $record_code;
        }

        $error_msg = null;
        if (!empty($record['error_code'])) {
            $error_type = $catalog->error((string) $record['error_code']);
            $error_msg = $error_type ? $error_type->message() : (string) $record['error_code'];
        }

        return [
            'id' => (int) $record['id'],
            'input' => (string) $record['input_value'],
            'final' => $record['final_value'] !== null ? (string) $record['final_value'] : null,
            'corrections' => $correction_msgs,
            'error' => $error_msg,
            'created_at' => (string) $record['created_at'],
        ];
    }
}
