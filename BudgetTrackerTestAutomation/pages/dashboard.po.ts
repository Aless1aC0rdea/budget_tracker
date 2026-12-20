import { Locator, expect } from "@playwright/test";
import { Base } from "./base.po";
import { navigateTo } from "../utils/navigation.util";

/** Pagina Panou (spec 3.4). */
export class Dashboard extends Base {
  async open(): Promise<void> {
    await navigateTo(this.page, "/panou");
  }

  async clickAddTransaction(): Promise<void> {
    await this.addTransactionButton.click();
    await this.page.waitForURL(/\/tranzactii\/adauga$/);
  }

  async assertDashboardDefaultState(username: string): Promise<void> {
    await expect.soft(this.page).toHaveURL(/\/panou$/);
    await expect.soft(this.page.getByRole("heading", { level: 1 })).toHaveText("Panou");
    await expect.soft(this.currentUser).toHaveText(username);
    await expect.soft(this.addTransactionButton).toHaveText("Adaugă tranzacție");
  }

  async assertBalance(text: string, negative: boolean = false): Promise<void> {
    await expect.soft(this.balance).toHaveText(text);
    if (negative) {
      await expect.soft(this.balance).toHaveClass(/negative/);
    } else {
      await expect.soft(this.balance).not.toHaveClass(/negative/);
    }
  }

  async assertMonthTotals(income: string, expense: string): Promise<void> {
    await expect.soft(this.monthIncome).toHaveText(income);
    await expect.soft(this.monthExpense).toHaveText(expense);
  }

  async assertLatestTransactionsCount(count: number): Promise<void> {
    await expect.soft(this.latestRows).toHaveCount(count);
  }

  async assertBudgetAlert(text: string): Promise<void> {
    await expect.soft(this.budgetAlerts).toContainText(text);
  }

  async assertNoBudgetAlerts(): Promise<void> {
    await expect.soft(this.budgetAlerts).toHaveCount(0);
  }

  private readonly balance: Locator = this.page.locator("#balance");
  private readonly monthIncome: Locator = this.page.locator("#month-income");
  private readonly monthExpense: Locator = this.page.locator("#month-expense");
  private readonly latestRows: Locator = this.page.locator("#latest-transactions tbody tr");
  private readonly budgetAlerts: Locator = this.page.locator("#budget-alerts");
  private readonly addTransactionButton: Locator = this.page.locator("#add-transaction");
}
