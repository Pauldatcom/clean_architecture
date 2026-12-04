<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Pass;

/**
 * Repository Pattern : abstraction de la persistance.
 *
 * Le UseCase dépend de cette interface (DIP), pas d'une
 * implémentation concrète → on peut brancher un stockage
 * en mémoire, en BD, en fichier, etc. sans le modifier.
 */
interface PassRepositoryInterface
{
    public function getPassById(int $id): ?Pass;

    /**
     * Persiste l'état courant d'un Pass (utile pour les
     * implémentations qui ne partagent pas la même référence).
     */
    public function save(Pass $pass): void;
}