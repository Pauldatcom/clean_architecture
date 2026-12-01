import { Beverage } from '../Beverage';
import { Size } from '../Size';

/**
 * Classe de base pour tous les produits du coffeeshop.
 * Stocke le nom et la taille, et fournit une implémentation
 * par défaut de getDescription().
 *
 * SRP : cette classe ne s'occupe que de stocker les données
 * d'un produit de base (sans topping).
 */
export abstract class BaseBeverage implements Beverage {
  constructor(
    private readonly name: string,
    private readonly size: Size,
  ) {}

  getName(): string {
    return this.name;
  }

  getSize(): Size {
    return this.size;
  }

  /** Prix par taille — chaque sous-classe fournit sa table. */
  abstract getCost(): number;

  getDescription(): string {
    return `${this.name} ${this.size}`;
  }
}