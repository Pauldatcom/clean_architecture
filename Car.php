<?php

declare(strict_types=1);

/**
 * Car : représente une voiture avec un nom, un prix de base
 * et entre 0 et N options.
 *
 * SRP : la classe Car ne s'occupe que de stocker ses données
 * et de calculer son prix total — elle ne sait pas comment
 * chaque option est calculée (délégué à Option).
 *
 * DIP : elle dépend de l'abstraction Option, pas d'une implé
 * concrète → testable avec des mocks.
 */
final class Car
{
    private string $name;
    private float $basePrice;

    /** @var Option[] */
    private array $options = [];

    public function __construct(string $name, float $basePrice)
    {
        if ($basePrice < 0) {
            throw new \InvalidArgumentException('Le prix de base doit être positif.');
        }
        $this->name      = $name;
        $this->basePrice = $basePrice;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getBasePrice(): float
    {
        return $this->basePrice;
    }

    /** @return Option[] */
    public function getOptions(): array
    {
        return $this->options;
    }

    public function addOption(Option $option): void
    {
        $this->options[] = $option;
    }

    /**
     * Prix total = prix de base + surcoût de chaque option.
     * Chaque option reçoit le prix de base (et non le total
     * accumulé) conformément à l'énoncé.
     */
    public function getTotalPrice(): float
    {
        $total = $this->basePrice;
        foreach ($this->options as $option) {
            $total += $option->calculate($this->basePrice);
        }
        return $total;
    }

    public function describe(): string
    {
        $lines = [
            sprintf('%s — prix de base : %.2f €', $this->name, $this->basePrice),
        ];
        foreach ($this->options as $option) {
            $lines[] = sprintf(
                '  + %s : + %.2f €',
                $option->getName(),
                $option->calculate($this->basePrice)
            );
        }
        $lines[] = sprintf('TOTAL : %.2f €', $this->getTotalPrice());
        return implode(PHP_EOL, $lines);
    }
}