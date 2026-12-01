import { Beverage } from './Beverage';

/**
 * Order : représente une commande composée de plusieurs produits.
 *
 * SRP : cette classe ne fait qu'agréger des Beverage et calculer
 *   le total — elle ne connaît ni les toppings ni les tailles.
 *
 * DIP : dépend de l'abstraction Beverage, pas des classes concrètes.
 */
export class Order {
  private items: Beverage[] = [];

  add(item: Beverage): void {
    this.items.push(item);
  }

  getItems(): readonly Beverage[] {
    return this.items;
  }

  getTotal(): number {
    return this.items.reduce((sum, item) => sum + item.getCost(), 0);
  }

  describe(): string {
    const lines: string[] = [];
    let total = 0;

    this.items.forEach((item, i) => {
      const cost = item.getCost();
      total += cost;
      const label = item.getDescription();
      const price = cost.toFixed(2).padStart(5);
      lines.push(`${String(i + 1).padStart(2)}. ${label.padEnd(45)} ${price}€`);
    });

    lines.push('─'.repeat(55));
    lines.push(`TOTAL ${' '.repeat(46)} ${total.toFixed(2).padStart(5)}€`);

    return lines.join('\n');
  }
}