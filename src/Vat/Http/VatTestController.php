<?php
declare(strict_types=1);

namespace Vat\Http;

use Vat\Services\Shared\VatService;
use Vat\Enums\Shared\InputSource;

final class VatTestController
{
    public function __construct(
        private VatService $service
    ) {
    }

    public function index(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $title = _('Test a single VAT');
        $base_path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $input = '';
        $final = null;
        $status = null;
        $corrections = [];
        $error_msg = null;

        if ($method === 'POST') {
            $input = (string) ($_POST['vat'] ?? '');

            try {
                $result = $this->service->process($input, InputSource::MANUAL);
                $status = $result->status->value;
                $final = $result->finalValue;

                foreach ($result->corrections as $correction) {
                    $corrections[] = $correction->message();
                }

                if ($result->error) {
                    $error_msg = $result->error->message();
                }
            } catch (\Throwable $e) {
                $status = 'Error';
                $error_msg = _('Unexpected error: ') . $e->getMessage();
            }
        }


        require __DIR__ . '/../../../views/test.php';
    }
}
