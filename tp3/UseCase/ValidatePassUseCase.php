<?php

declare(strict_types=1);

namespace App\UseCase;

use App\DTO\ScanRequestDTO;
use App\DTO\ScanResponseDTO;
use App\Entity\Pass;
use App\Presenter\ScanPresenterInterface;
use App\Repository\PassRepositoryInterface;

/**
 * Use Case : validation d'un Pass à une borne.
 *
 * Exercice 2 : initialement les Pass étaient instanciés dans
 * le constructeur. Depuis l'Exercice 3, ils sont chargés
 * depuis un Repository (injection de dépendance).
 *
 * Exercice 4 : execute() prend un input DTO + un presenter,
 * ne retourne rien, et délègue le DTO de sortie au presenter.
 *
 * DIP : dépend de PassRepositoryInterface (abstraction).
 */
final class ValidatePassUseCase
{
    public function __construct(
        private readonly PassRepositoryInterface $repository,
    ) {
    }

    public function execute(ScanRequestDTO $request, ScanPresenterInterface $presenter): void
    {
        $pass = $this->repository->getPassById($request->passId);

        if ($pass === null) {
            $presenter->present(new ScanResponseDTO($request->passId, 0, false));
            return;
        }

        $granted = $pass->scan($request->timestamp);

        // On persiste l'état mis à jour (transparent pour l'in-memory,
        // obligatoire pour la BD).
        $this->repository->save($pass);

        $presenter->present(new ScanResponseDTO(
            $pass->getId(),
            $pass->getTicketCount(),
            $granted,
        ));
    }
}