<?php

declare(strict_types=1);

namespace App\Entity;

/**
 * Pass : entité représentant une carte de transport (type Navigo).
 *
 * Propriétés exigées par l'énoncé :
 *   - id              : identifiant unique de la carte
 *   - ticketCount     : nombre de tickets restants
 *   - lastUsedAt      : timestamp de la dernière utilisation
 *
 * Champ interne supplémentaire :
 *   - validUntil      : timestamp d'expiration du ticket en cours de validité
 *     (permet de gérer l'extension de 30 min sur correspondance)
 *
 * Règles métier :
 *   - 1 passage = 1 ticket décompté (sauf si on est dans la fenêtre de
 *     validité du ticket précédent → correspondance, pas de décompte).
 *   - Après un passage, le ticket décompté reste valable 1h30 (5400 s).
 *   - Si rescan dans cette fenêtre → validité étendue de 30 min (1800 s).
 *   - Plus de ticket → accès refusé.
 */
final class Pass
{
    public const VALIDITY_SECONDS   = 5400; // 1h30
    public const EXTENSION_SECONDS  = 1800; // 30 min

    private ?int $validUntil = null;

    public function __construct(
        private readonly int $id,
        private int $ticketCount,
        private ?int $lastUsedAt = null,
    ) {
        if ($ticketCount < 0) {
            throw new \InvalidArgumentException('Le nombre de tickets ne peut pas être négatif.');
        }
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTicketCount(): int
    {
        return $this->ticketCount;
    }

    public function getLastUsedAt(): ?int
    {
        return $this->lastUsedAt;
    }

    public function getValidUntil(): ?int
    {
        return $this->validUntil;
    }

    /**
     * Factory utilisée par les Repository pour réhydrater
     * une entité depuis la persistance (BD, fichier…).
     */
    public static function fromState(
        int $id,
        int $ticketCount,
        ?int $lastUsedAt,
        ?int $validUntil,
    ): self {
        $pass = new self($id, $ticketCount, $lastUsedAt);
        $pass->validUntil = $validUntil;
        return $pass;
    }

    /**
     * Tente un passage à la borne au timestamp $timestamp.
     *
     * @return bool true si l'accès est autorisé, false sinon.
     */
    public function scan(int $timestamp): bool
    {
        // 1. Dans la fenêtre de validité ? → correspondance, pas de décompte.
        if ($this->isWithinValidity($timestamp)) {
            $this->validUntil += self::EXTENSION_SECONDS;
            $this->lastUsedAt = $timestamp;
            return true;
        }

        // 2. Plus de ticket → refus.
        if ($this->ticketCount <= 0) {
            return false;
        }

        // 3. Passage normal → décompte d'un ticket, ouverture de la fenêtre.
        $this->ticketCount--;
        $this->lastUsedAt  = $timestamp;
        $this->validUntil  = $timestamp + self::VALIDITY_SECONDS;

        return true;
    }

    /**
     * Indique si un accès serait autorisé au timestamp $timestamp,
     * SANS effectuer de passage ni de décompte.
     */
    public function canAccess(int $timestamp): bool
    {
        return $this->isWithinValidity($timestamp) || $this->ticketCount > 0;
    }

    private function isWithinValidity(int $timestamp): bool
    {
        return $this->validUntil !== null && $timestamp <= $this->validUntil;
    }
}