import { Size } from '../Size';
import { BaseBeverage } from './BaseBeverage';

/**
 * Hash : bloc de résine de cannabis.
 *   S : 2.00€   M : 2.50€   L : 3.00€
 */
export class Hash extends BaseBeverage {
  constructor(size: Size) {
    super('Hash', size);
  }

  getCost(): number {
    switch (this.getSize()) {
      case Size.S: return 2.0;
      case Size.M: return 2.5;
      case Size.L: return 3.0;
    }
  }
}