import { Page } from "@playwright/test";

export async function navigateToBaseUrl(page: Page): Promise<void> {
  await page.goto(process.env.BASE_URL!);
  await page.waitForLoadState("domcontentloaded");
}

/** Deschide o pagina a aplicatiei dupa ruta ei, ex. "/tranzactii". */
export async function navigateTo(page: Page, path: string): Promise<void> {
  await page.goto(`${process.env.BASE_URL}${path}`);
  await page.waitForLoadState("domcontentloaded");
}
