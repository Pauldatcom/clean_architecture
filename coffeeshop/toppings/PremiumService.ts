import { ToppingDecorator } from '../ToppingDecorator';
import { Size } from '../Size';

/**
 * Premium Service : service premium (livraison prioritaire,
 *   emballage hermétique, rolling paper premium).
 *   Surcoût variable selon la taille :
 *     S : +0.50€    M : +1.00€    L : +1.50€
 */
export class PremiumService extends ToppingDecorator {
  getCost(): number {
    const base = this.beverage.getCost();
    switch (this.getSize()) {
      case Size.S: return base + 0.5;
      case Size.M: return base + 1.0;
      case Size.L: return base + 1.5;
    }
  }

  getDescription(): string {
    return `${this.beverage.getDescription()}, Premium Service`;
  }
}