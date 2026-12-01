import { ToppingDecorator } from '../ToppingDecorator';

/**
 * Hash Oil : huile de haschich concentrée — surcoût fixe de +1.00€.
 */
export class HashOil extends ToppingDecorator {
  getCost(): number {
    return this.beverage.getCost() + 1.0;
  }

  getDescription(): string {
    return `${this.beverage.getDescription()}, Hash Oil`;
  }
}