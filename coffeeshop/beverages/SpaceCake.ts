import { Size } from '../Size';
import { BaseBeverage } from './BaseBeverage';

/**
 * Space Cake : gâteau au cannabis (edible).
 *   S : 3.00€   M : 4.00€   L : 5.00€
 */
export class SpaceCake extends BaseBeverage {
  constructor(size: Size) {
    super('Space Cake', size);
  }

  getCost(): number {
    switch (this.getSize()) {
      case Size.S: return 3.0;
      case Size.M: return 4.0;
      case Size.L: return 5.0;
    }
  }
}