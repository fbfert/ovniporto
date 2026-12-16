import type { ptBR } from './pt-BR';

/** The dictionary shape with literal strings widened, so other languages can hold their own text. */
type Widen<T> = T extends string
    ? string
    : T extends (...args: infer A) => infer R
      ? (...args: A) => Widen<R>
      : T extends object
        ? { readonly [K in keyof T]: Widen<T[K]> }
        : T;

export type Dictionary = Widen<typeof ptBR>;

/** The panel is used by the team in Lages and stays in Portuguese. */
export type LocalizedDictionary = Omit<Dictionary, 'panel'>;
