import { Beverage } from './Beverage';
import { Size } from './Size';

/**
 * Décorateur abstrait pour les toppings.
 *
 * Design pattern Decorator :
 *   - Implémente Beverage (donc un Topping EST un Beverage)
 *   - Contient une référence vers le Beverage qu'il décore
 *   - Délègue getName/getSize au Beverage sous-jacent
 *   - Chaque sous-classe ajoute son surcoût dans getCost()
 *     et son nom dans getDescription()
 *
 * OCP : ajouter un nouveau topping = nouvelle sous-classe,
 *   aucune modification des classes existantes.
 * LSP : un Topping est un Beverage, donc substitutable partout.
 */
export abstract class ToppingDecorator implements Beverage {
  constructor(protected readonly beverage: Beverage) {}

  getName(): string {
    return this.beverage.getName();
  }

  getSize(): Size {
    return this.beverage.getSize();
  }

  abstract getCost(): number;

  getDescription(): string {
    return this.beverage.getDescription();
  }
}