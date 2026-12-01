import { Size } from './Size';
import { PreRoll } from './beverages/PreRoll';
import { Hash } from './beverages/Hash';
import { PremiumWeed } from './beverages/PremiumWeed';
import { SpaceCake } from './beverages/SpaceCake';
import { CBDOil } from './toppings/CBDOil';
import { HashOil } from './toppings/HashOil';
import { Kief } from './toppings/Kief';
import { PremiumService } from './toppings/PremiumService';
import { Order } from './Order';

// ─── Commande 1 : un client prend plusieurs produits ──────────────────
const order1 = new Order();

// Premium Weed L + Kief + Premium Service (decorator empilés)
order1.add(new PremiumService(new Kief(new PremiumWeed(Size.L))));

// Space Cake M (seul)
order1.add(new SpaceCake(Size.M));

// Hash S + CBD Oil
order1.add(new CBDOil(new Hash(Size.S)));

console.log('=== Commande 1 ===');
console.log(order1.describe());
console.log();

// ─── Commande 2 : un autre client ─────────────────────────────────────
const order2 = new Order();

// Pre-roll S + Hash Oil
order2.add(new HashOil(new PreRoll(Size.S)));

// Premium Weed M + Kief + CBD Oil + Premium Service (4 niveaux)
order2.add(new PremiumService(new CBDOil(new Kief(new PremiumWeed(Size.M)))));

console.log('=== Commande 2 ===');
console.log(order2.describe());
console.log();

// ─── Vérification des prix ───────────────────────────────────────────
console.log('=== Vérifications ===');
console.log(`Pre-roll S  = ${new PreRoll(Size.S).getCost()}€  (attendu: 1.00)`);
console.log(`Hash M      = ${new Hash(Size.M).getCost()}€  (attendu: 2.50)`);
console.log(`Premium L   = ${new PremiumWeed(Size.L).getCost()}€  (attendu: 7.50)`);
console.log(`SpaceCake L = ${new SpaceCake(Size.L).getCost()}€  (attendu: 5.00)`);
console.log(`PremiumWeed L + Kief + PremiumService = ${new PremiumService(new Kief(new PremiumWeed(Size.L))).getCost()}€  (attendu: 10.00)`);