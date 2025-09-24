<?php
declare(strict_types=1);

namespace Vat\Services\Shared;

use Vat\Services\Shared\VatService;
use Vat\Enums\Shared\InputSource;

final class VatCsvImporter
{
    /**
     * @param string     $path
     * @param VatService $svc
     * @return array{
     *   total:int,
     *   valid:int,
     *   corrected:int,
     *   invalid:int,
     *   skipped:int,
     *   errors: array<int, array{line:int, message:string}>
     * }
     */
    public function import(string $path, VatService $svc): array
    {
        $summary = [
            'total' => 0,
            'valid' => 0,
            'corrected' => 0,
            'invalid' => 0,
            'skipped' => 0,
            'errors' => [],
        ];

        try {
            $handle = @fopen($path, 'rb');
            if ($handle === false) {
                throw new \RuntimeException(_('Cannot open uploaded file.'));
            }

            $headers = fgetcsv($handle, 0, ',');
            if ($headers === false) {
                fclose($handle);
                throw new \RuntimeException(_('Cannot read CSV header.'));
            }

            $headers = array_map(fn($header) => strtolower(trim((string) $header)), $headers);
            $vat_index = array_search('vat_number', $headers, true);
            if ($vat_index === false) {
                fclose($handle);
                throw new \RuntimeException(_("Missing 'vat_number' header."));
            }

            $line = 1;
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                $line++;

                if (!isset($row[$vat_index])) {
                    $summary['skipped']++;
                    continue;
                }

                $vat = (string) $row[$vat_index];
                if (trim($vat) === '') {
                    $summary['skipped']++;
                    continue;
                }

                try {
                    $result = $svc->process($vat, InputSource::CSV);
                    $summary['total']++;

                    $status = $result->status->value;
                    if ($status === 'valid') {
                        $summary['valid']++;
                    } elseif ($status === 'corrected') {
                        $summary['corrected']++;
                    } else {
                        $summary['invalid']++;
                    }
                } catch (\Throwable $e) {
                    $summary['errors'][] = [
                        'line' => $line,
                        'message' => _('Unexpected error while processing line: ') . $e->getMessage(),
                    ];
                }
            }

            fclose($handle);
        } catch (\Throwable $e) {
            $summary['errors'][] = ['line' => 0, 'message' => $e->getMessage()];
        }

        return $summary;
    }
}
