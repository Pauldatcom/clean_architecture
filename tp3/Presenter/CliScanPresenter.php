<?php

declare(strict_types=1);

namespace App\Presenter;

use App\DTO\ScanResponseDTO;
use App\View\CliScanView;

/**
 * Presenter (Adapter) : reçoit le DTO de sortie du UseCase
 * et formatte la vue finale.
 *
 * C'est l'unique composant qui connaît la couche View →
 * le UseCase reste pur métier (DIP/OCP).
 */
final class CliScanPresenter implements ScanPresenterInterface
{
    public function __construct(
        private readonly CliScanView $view,
    ) {
    }

    public function present(ScanResponseDTO $response): void
    {
        $this->view->render($response);
    }
}