<?php

declare(strict_types=1);

/**
 * OptionFactory : fabrique des options à partir d'un nom string.
 *
 * SRP : cette classe ne fait que créer des Options — elle ne
 * connaît ni les voitures ni le calcul des prix.
 *
 * OCP : pour ajouter une nouvelle option, il suffit d'ajouter
 * un case dans le match — pas de modification des classes Car.
 */
final class OptionFactory
{
    public static function create(string $name): Option
    {
        return match (strtolower($name)) {
            'abs'      => new ABSOption(),
            'auto'     => new AutomaticGearboxOption(),
            'sunroof'  => new SunroofOption(),
            default    => throw new \InvalidArgumentException(
                sprintf('Option inconnue : "%s"', $name)
            ),
        };
    }
}

/**
 * CarFactory : fabrique des voitures complètes (nom, prix de
 * base, options) à partir de données simples (string, float).
 *
 * Design pattern Factory : encapsule la logique de création
 * et de configuration d'un objet complexe (une Car avec ses
 * options) afin que le client n'ait pas à connaître les classes
 * concrètes d'options.
 */
final class CarFactory
{
    /**
     * @param string   $name        Nom de la voiture
     * @param float    $basePrice   Prix de base (€)
     * @param string[] $optionNames Liste de noms d'options à ajouter
     */
    public static function create(
        string $name,
        float $basePrice,
        array $optionNames = []
    ): Car {
        $car = new Car($name, $basePrice);
        foreach ($optionNames as $optionName) {
            $car->addOption(OptionFactory::create($optionName));
        }
        return $car;
    }
}