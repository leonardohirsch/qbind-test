<?php
declare(strict_types=1);

namespace Vat\Http;

use Vat\Services\Shared\VatService;
use Vat\Services\Shared\VatCsvImporter;

final class VatUploadController
{
    public function __construct(
        private VatService $service,
        private VatCsvImporter $importer,
        private array $config
    ) {
    }
    public function form(): void
    {
        $title = _('Upload VAT CSV');
        $base_path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        require __DIR__ . '/../../../views/upload_form.php';
    }

    public function handleUpload(): void
    {
        if (!isset($_FILES['file']) || !is_array($_FILES['file'])) {
            $this->renderError(_('No file provided.'));
            return;
        }
        $file = $_FILES['file'];

        if ((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $this->renderError($this->uploadErrorMessage((int) $file['error']));
            return;
        }

        $file_name = (string) ($file['name'] ?? '');
        $file_extension_ok = in_array(strtolower(pathinfo($file_name, PATHINFO_EXTENSION)), $this->config['upload']['allowed_extensions'] ?? [], true);

        if ($file_extension_ok === false) {
            $this->renderError(_('Only .csv files are accepted.'));
            return;
        }

        $file_tmp_path = (string) ($file['tmp_name'] ?? '');
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $file_mime = $finfo->file($file_tmp_path) ?: '';
        $file_mime_ok = in_array($file_mime, $this->config['upload']['allowed_mimes'] ?? [], true);
        if ($file_mime_ok === false) {
            $this->renderError(_('Invalid MIME type for CSV upload.'));
            return;
        }

        $import_result = $this->importer->import($file_tmp_path, $this->service);
        $base_path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        require __DIR__ . '/../../../views/upload_result.php';
    }

    private function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_PARTIAL => _('The uploaded file was only partially uploaded.'),
            UPLOAD_ERR_NO_FILE => _('No file was uploaded.'),
            default => _('Unknown upload error.'),
        };
    }

    private function renderError(string $msg): void
    {
        http_response_code(400);
        $title = _('Upload error');
        $base_path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        require __DIR__ . '/../../../views/upload_error.php';
    }
}
