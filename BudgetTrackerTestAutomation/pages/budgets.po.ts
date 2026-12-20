import { Locator, expect } from "@playwright/test";
import { Base } from "./base.po";
import { navigateTo } from "../utils/navigation.util";

/** Pagina Bugete (spec 3.7). */
export class Budgets extends Base {
  async open(): Promise<void> {
    await navigateTo(this.page, "/bugete");
  }

  /** Stabileste un buget pentru luna afisata (implicit luna curenta). */
  async setBudget(category: string, amount: string): Promise<void> {
    await this.open();
    await this.category.selectOption({ label: category });
    await this.amount.fill(amount);
    await this.saveButton.click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  /**
   * Verifica un buget: suma cheltuita, culoarea barei (green / yellow / red),
   * procentul si mesajul (spec 3.7).
   */
  async assertBudget(category: string, b: { limit: string; spent: string; remaining: string; level: "green" | "yellow" | "red"; percent: string; message?: string }): Promise<void> {
    const card = this.cards.filter({ has: this.page.getByRole("heading", { name: category, exact: true }) });
    await expect.soft(card).toHaveCount(1);
    await expect.soft(card).toHaveAttribute("data-level", b.level);
    const values = card.locator("dd");
    await expect.soft(values).toHaveText([b.limit, b.spent, b.remaining]);
    await expect.soft(card.locator(".budget-percent")).toHaveText(b.percent);
    if (b.message) {
      await expect.soft(card.locator(".budget-msg")).toHaveText(b.message);
    } else {
      await expect.soft(card.locator(".budget-msg")).toHaveCount(0);
    }
  }

  async assertBudgetCount(count: number): Promise<void> {
    await expect.soft(this.cards).toHaveCount(count);
  }

  private readonly cards: Locator = this.page.locator("#budget-list .budget");
  private readonly category: Locator = this.page.locator("#budget-category");
  private readonly amount: Locator = this.page.locator("#budget-amount");
  private readonly saveButton: Locator = this.page.locator("#save-budget");
}
