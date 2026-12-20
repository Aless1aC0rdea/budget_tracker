import { Locator, Page, expect } from "@playwright/test";

/**
 * Elementele comune tuturor paginilor (spec 3.1): meniul, username-ul,
 * comutatorul de limba, butonul Deconectare si mesajele de confirmare / eroare.
 */
export class Base {
  constructor(public page: Page) {}

  async clickMenu(name: string): Promise<void> {
    await this.menu.getByRole("link", { name, exact: true }).click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  async switchLanguage(lang: "RO" | "EN"): Promise<void> {
    await (lang === "RO" ? this.langRo : this.langEn).click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  async logout(): Promise<void> {
    await this.logoutButton.click();
    await this.page.waitForURL(/\/autentificare$/);
  }

  async logoutAndClose(): Promise<void> {
    if (await this.logoutButton.isVisible()) {
      await this.logout();
    }
    await this.page.close();
  }

  async assertMenuItems(items: string[]): Promise<void> {
    await expect.soft(this.menu.getByRole("link")).toHaveText(items);
  }

  async assertSuccessMessage(text: string): Promise<void> {
    await expect.soft(this.flashSuccess).toHaveText(text);
  }

  async assertErrorMessage(text: string): Promise<void> {
    await expect.soft(this.flashError).toHaveText(text);
  }

  /** Spec 3.1: mesajul de eroare apare sub campul la care se refera. */
  async assertFieldError(field: string, text: string): Promise<void> {
    await expect.soft(this.page.locator(`#error-${field}`)).toHaveText(text);
  }

  async assertNoFieldErrors(): Promise<void> {
    await expect.soft(this.page.locator(".field-error")).toHaveCount(0);
  }

  protected readonly menu: Locator = this.page.locator("#main-nav");
  protected readonly currentUser: Locator = this.page.locator("#current-user");
  protected readonly langRo: Locator = this.page.locator("#lang-ro");
  protected readonly langEn: Locator = this.page.locator("#lang-en");
  protected readonly logoutButton: Locator = this.page.locator("#logout-button");
  protected readonly flashSuccess: Locator = this.page.locator("#flash-success");
  protected readonly flashError: Locator = this.page.locator("#flash-error");
}
