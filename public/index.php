<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../config/config.php';

$pdo = new PDO(
    $config['db']['dsn'],
    $config['db']['user'],
    $config['db']['pass'],
    $config['db']['options'] ?? []
);

if (!is_dir($config['upload']['dir'])) {
    @mkdir($config['upload']['dir'], 0775, true);
}

use Vat\Services\Shared\BaseCorrector;
use Vat\Services\It\ItalianVatValidator;
use Vat\Services\Shared\PdoVatRepository;
use Vat\Services\Shared\VatService;
use Vat\Services\Shared\VatCsvImporter;
use Vat\Http\VatUploadController;
use Vat\Http\VatResultsController;
use Vat\Http\VatTestController;
use Vat\Services\Shared\MemoryCodeCatalog;
use Vat\Enums\Shared\GenericCorrection;
use Vat\Enums\It\ItCorrection;
use Vat\Enums\Shared\GenericError;
use Vat\Enums\It\ItError;

$repository = new PdoVatRepository($pdo);
$corrector = new BaseCorrector();
$vat_service = new VatService($corrector, new ItalianVatValidator(), $repository);
$importer = new VatCsvImporter();

$upload_controller = new VatUploadController($vat_service, $importer, $config);

$catalog = new MemoryCodeCatalog(
    [GenericCorrection::class, ItCorrection::class],
    [GenericError::class, ItError::class]
);
$results_controller = new VatResultsController($repository, $catalog);
$testController = new VatTestController($vat_service);


$base_path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';


if ($base_path !== '' && $base_path !== '/') {
    $path = substr($path, strlen($base_path)) ?: '/';
}


if ($path === '/upload' && $method === 'GET') {
    $upload_controller->form();
} elseif ($path === '/upload' && $method === 'POST') {
    $upload_controller->handleUpload();
} elseif ($path === '/results' && $method === 'GET') {
    $results_controller->index();
} elseif ($path === '/test' && ($method === 'GET' || $method === 'POST')) {
    $testController->index();
} else {
    $title = 'VAT App';
    require __DIR__ . '/../views/home.php';
}
