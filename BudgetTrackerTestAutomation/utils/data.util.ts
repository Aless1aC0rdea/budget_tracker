/**
 * Date de test.
 * Fiecare rulare foloseste un username nou (doar litere si cifre, max 20 caractere),
 * ca testele sa nu depinda de datele ramase de la rularile anterioare.
 */
export function uniqueUsername(prefix: string = "tst"): string {
  return `${prefix}${Date.now().toString(36)}`.slice(0, 20);
}

export function emailFor(username: string): string {
  return `${username}@budget.test`;
}

/** Data de azi in formatul unui camp <input type="date">: AAAA-LL-ZZ (ora locala). */
export function isoDate(offsetDays: number = 0): string {
  const d = new Date();
  d.setDate(d.getDate() + offsetDays);
  const mm = String(d.getMonth() + 1).padStart(2, "0");
  const dd = String(d.getDate()).padStart(2, "0");
  return `${d.getFullYear()}-${mm}-${dd}`;
}

/** Data de azi asa cum o afiseaza aplicatia in romana: ZZ.LL.AAAA */
export function roDate(offsetDays: number = 0): string {
  const [y, m, d] = isoDate(offsetDays).split("-");
  return `${d}.${m}.${y}`;
}

/** Data de azi asa cum o afiseaza aplicatia in engleza: MM/DD/YYYY */
export function enDate(offsetDays: number = 0): string {
  const [y, m, d] = isoDate(offsetDays).split("-");
  return `${m}/${d}/${y}`;
}

export const PASSWORD = (): string => process.env.PASSWORD || "Test1234";
