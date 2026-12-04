<?php

declare(strict_types=1);

namespace App\DTO;

/**
 * DTO d'entrée (request) du UseCase ValidatePass.
 */
final class ScanRequestDTO
{
    public function __construct(
        public readonly int $passId,
        public readonly int $timestamp,
    ) {
    }
}