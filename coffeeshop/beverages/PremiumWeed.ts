import { Size } from '../Size';
import { BaseBeverage } from './BaseBeverage';

/**
 * Premium Weed : fleurs top-shelf (sativa/indica premium).
 *   S : 5.00€   M : 6.50€   L : 7.50€
 */
export class PremiumWeed extends BaseBeverage {
  constructor(size: Size) {
    super('Premium Weed', size);
  }

  getCost(): number {
    switch (this.getSize()) {
      case Size.S: return 5.0;
      case Size.M: return 6.5;
      case Size.L: return 7.5;
    }
  }
}