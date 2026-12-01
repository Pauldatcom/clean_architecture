import { Size } from '../Size';
import { BaseBeverage } from './BaseBeverage';

/**
 * Pre-roll : joint roulé prêt à fumer.
 *   S : 1.00€   M : 1.50€   L : 2.00€
 */
export class PreRoll extends BaseBeverage {
  constructor(size: Size) {
    super('Pre-roll', size);
  }

  getCost(): number {
    switch (this.getSize()) {
      case Size.S: return 1.0;
      case Size.M: return 1.5;
      case Size.L: return 2.0;
    }
  }
}