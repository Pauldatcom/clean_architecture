<?php

declare(strict_types=1);

/**
 * Interface Option : contrat pour toute option de voiture.
 *
 * Respecte OCP (Open/Closed Principle) : on peut ajouter de nouvelles
 * options sans modifier la classe Car — il suffit d'implémenter Option.
 */
interface Option
{
    public function getName(): string;

    /**
     * Retourne le surcoût (en €) appliqué par cette option
     * pour un prix de base donné.
     */
    public function calculate(float $basePrice): float;
}

// ─── Options concrètes ──────────────────────────────────────────────

final class ABSOption implements Option
{
    public function getName(): string
    {
        return 'ABS';
    }

    public function calculate(float $basePrice): float
    {
        return 3000.0; // +3000€ fixes
    }
}

final class AutomaticGearboxOption implements Option
{
    public function getName(): string
    {
        return 'Boîte automatique';
    }

    public function calculate(float $basePrice): float
    {
        return $basePrice * 0.10; // +10 % du prix de base
    }
}

final class SunroofOption implements Option
{
    public function getName(): string
    {
        return 'Toit ouvrant';
    }

    public function calculate(float $basePrice): float
    {
        return $basePrice * 0.10 + 5000.0; // +10 % du prix de base + 5000€
    }
}