import { Browser, Page } from "@playwright/test";

/** Fiecare suita porneste intr-un context nou: fara cookie-uri, fara sesiune, limba implicita (RO). */
export async function init(browser: Browser): Promise<Page> {
  const context = await browser.newContext();
  return context.newPage();
}
