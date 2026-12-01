import { ToppingDecorator } from '../ToppingDecorator';

/**
 * CBD Oil : huile de CBD — surcoût fixe de +0.50€.
 */
export class CBDOil extends ToppingDecorator {
  getCost(): number {
    return this.beverage.getCost() + 0.5;
  }

  getDescription(): string {
    return `${this.beverage.getDescription()}, CBD Oil`;
  }
}