<?php
declare(strict_types=1);

namespace Vat\Services\Shared;

use PDO;
use Vat\Contracts\Shared\VatRepository;
use Vat\Enums\Shared\VatStatus;

final class PdoVatRepository implements VatRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function insert(array $record): void
    {
        $sql = "INSERT INTO vat_numbers
            (input_value, final_value, status, corrections, error_code, source, created_at)
            VALUES (:input_value, :final_value, :status, :corrections, :error_code, :source, :created_at)";
        $stmt = $this->pdo->prepare($sql);
        $record['corrections'] = json_encode($record['corrections'] ?? [], JSON_UNESCAPED_UNICODE);
        $stmt->execute($record);
    }

    public function findByStatus(VatStatus $status): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM vat_numbers WHERE status = :status ORDER BY id DESC");
        $stmt->execute([':status' => $status->value]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
