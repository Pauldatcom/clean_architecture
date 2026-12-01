import { ToppingDecorator } from '../ToppingDecorator';

/**
 * Kief : cristaux de THC purs — surcoût fixe de +1.00€.
 */
export class Kief extends ToppingDecorator {
  getCost(): number {
    return this.beverage.getCost() + 1.0;
  }

  getDescription(): string {
    return `${this.beverage.getDescription()}, Kief`;
  }
}