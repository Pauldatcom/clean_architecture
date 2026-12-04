<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Pass;

/**
 * Stockage brut en mémoire : un tableau d'instances de Pass.
 *
 * Comme on stocke directement les objets (passés par référence),
 * les modifications faites par le UseCase sont reflétées sans
 * nécessiter un save() explicite — mais save() est implémenté
 * pour respecter le contrat.
 */
final class InMemoryPassRepository implements PassRepositoryInterface
{
    /** @var array<int, Pass> */
    private array $passes = [];

    /**
     * @param Pass[] $passes Liste de Pass à pré-charger.
     */
    public function __construct(array $passes = [])
    {
        foreach ($passes as $pass) {
            $this->passes[$pass->getId()] = $pass;
        }
    }

    public function getPassById(int $id): ?Pass
    {
        return $this->passes[$id] ?? null;
    }

    public function save(Pass $pass): void
    {
        $this->passes[$pass->getId()] = $pass;
    }
}