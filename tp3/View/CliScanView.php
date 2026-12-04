<?php

declare(strict_types=1);

namespace App\View;

use App\DTO\ScanResponseDTO;

/**
 * View : formatage final de l'affichage terminal.
 *
 * Ne contient aucune logique métier — elle ne fait que
 * transformer un DTO en chaîne de caractères.
 */
final class CliScanView
{
    public function render(ScanResponseDTO $dto): void
    {
        $status = $dto->accessGranted
            ? "\033[32mAUTORISÉ\033[0m"
            : "\033[31mREFUSÉ\033[0m";

        printf(
            "Pass #%d — Tickets restants : %d — Accès : %s\n",
            $dto->passId,
            $dto->ticketsRemaining,
            $status
        );
    }
}