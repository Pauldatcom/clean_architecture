<?php

declare(strict_types=1);

namespace App\Presenter;

use App\DTO\ScanResponseDTO;

/**
 * Output Port : le UseCase ne retourne rien (Exercice 4),
 * il délègue la présentation au presenter via cette interface.
 */
interface ScanPresenterInterface
{
    public function present(ScanResponseDTO $response): void;
}