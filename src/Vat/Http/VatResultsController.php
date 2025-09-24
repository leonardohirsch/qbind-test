<?php
declare(strict_types=1);

namespace Vat\Http;

use Vat\Contracts\Shared\VatRepository;
use Vat\Contracts\Shared\CodeCatalog;
use Vat\Enums\Shared\VatStatus;
use Vat\Services\Shared\VatPresenter;

final class VatResultsController
{
    public function __construct(
        private VatRepository $repository,
        private CodeCatalog $catalog
    ) {
    }

    public function index(): void
    {
        $validRecords = $this->repository->findByStatus(VatStatus::VALID);
        $correctedRecords = $this->repository->findByStatus(VatStatus::CORRECTED);
        $invalidRecords = $this->repository->findByStatus(VatStatus::INVALID);

        $valid = array_map(fn($record) => VatPresenter::fromRecord($record, $this->catalog), $validRecords);
        $corrected = array_map(fn($record) => VatPresenter::fromRecord($record, $this->catalog), $correctedRecords);
        $invalid = array_map(fn($record) => VatPresenter::fromRecord($record, $this->catalog), $invalidRecords);
        $title = _('Results');

        require __DIR__ . '/../../../views/results.php';
    }
}
