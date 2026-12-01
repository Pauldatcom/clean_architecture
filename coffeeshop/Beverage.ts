import { Size } from './Size';

export interface Beverage {
  getName(): string;
  getCost(): number;
  getSize(): Size;
  getDescription(): string;
}