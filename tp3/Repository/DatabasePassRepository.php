<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Pass;
use PDO;

/**
 * Stockage utilisant une base de données (PDO / SQLite pour la démo).
 *
 * Le UseCase n'a aucune idée qu'il y a du SQL derrière : il
 * ne voit que PassRepositoryInterface. Le changement de
 * stockage est transparent → DIP + OCP respectés.
 */
final class DatabasePassRepository implements PassRepositoryInterface
{
    private PDO $pdo;

    /**
     * @param callable|null $seed Optionnel : fonction de seeding
     *   (utile pour initialiser des données de démo en SQLite in-memory).
     */
    public function __construct(PDO $pdo, ?callable $seed = null)
    {
        $this->pdo = $pdo;
        $this->initSchema();

        if ($seed !== null) {
            $seed($pdo);
        }
    }

    public function getPassById(int $id): ?Pass
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, ticket_count, last_used_at, valid_until FROM passes WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function save(Pass $pass): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT OR REPLACE INTO passes (id, ticket_count, last_used_at, valid_until)
             VALUES (:id, :tc, :lu, :vu)'
        );
        $stmt->execute([
            ':id' => $pass->getId(),
            ':tc' => $pass->getTicketCount(),
            ':lu' => $pass->getLastUsedAt(),
            ':vu' => $pass->getValidUntil(),
        ]);
    }

    private function initSchema(): void
    {
        $this->pdo->exec(
            'CREATE TABLE IF NOT EXISTS passes (
                id            INTEGER PRIMARY KEY,
                ticket_count  INTEGER  NOT NULL,
                last_used_at  INTEGER,
                valid_until   INTEGER
            )'
        );
    }

    /**
     * @param array<string, mixed> $row
     */
    private function hydrate(array $row): Pass
    {
        return Pass::fromState(
            (int) $row['id'],
            (int) $row['ticket_count'],
            $row['last_used_at'] !== null ? (int) $row['last_used_at'] : null,
            $row['valid_until'] !== null ? (int) $row['valid_until'] : null,
        );
    }
}