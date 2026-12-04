<?php

declare(strict_types=1);

namespace App\DTO;

/**
 * DTO de sortie (response) du UseCase ValidatePass.
 */
final class ScanResponseDTO
{
    public function __construct(
        public readonly int $passId,
        public readonly int $ticketsRemaining,
        public readonly bool $accessGranted,
    ) {
    }
}