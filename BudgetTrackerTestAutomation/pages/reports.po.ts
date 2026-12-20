import { Locator, expect } from "@playwright/test";
import { Base } from "./base.po";
import { navigateTo } from "../utils/navigation.util";

/** Pagina Rapoarte (spec 3.8). */
export class Reports extends Base {
  async open(): Promise<void> {
    await navigateTo(this.page, "/rapoarte");
  }

  async chooseMonth(monthName: string, year: string): Promise<void> {
    await this.month.selectOption({ label: monthName });
    await this.year.selectOption({ label: year });
    await this.showButton.click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  async assertTotals(income: string, expense: string, difference: string): Promise<void> {
    await expect.soft(this.income).toHaveText(income);
    await expect.soft(this.expense).toHaveText(expense);
    await expect.soft(this.difference).toHaveText(difference);
  }

  /** Randurile tabelului: [Categorie, Total, Procent] */
  async assertCategoryRows(rows: string[][]): Promise<void> {
    await expect.soft(this.tableRows).toHaveCount(rows.length);
    for (let i = 0; i < rows.length; i++) {
      await expect.soft(this.tableRows.nth(i).locator("td")).toHaveText(rows[i]);
    }
  }

  async assertChartsVisible(): Promise<void> {
    await expect.soft(this.pieChart).toBeVisible();
    await expect.soft(this.barChart).toBeVisible();
  }

  /** Spec 3.8: luna fara tranzactii -> mesaj in locul tabelului si al graficelor. */
  async assertNoTransactionsMessage(): Promise<void> {
    await expect.soft(this.noTransactions).toHaveText("Nu există tranzacții în luna selectată");
    await expect.soft(this.table).toHaveCount(0);
    await expect.soft(this.pieChart).toHaveCount(0);
    await expect.soft(this.barChart).toHaveCount(0);
  }

  async assertHeading(text: string): Promise<void> {
    await expect.soft(this.page.getByRole("heading", { level: 1 })).toHaveText(text);
  }

  private readonly month: Locator = this.page.locator("#pick-month");
  private readonly year: Locator = this.page.locator("#pick-year");
  private readonly showButton: Locator = this.page.locator("#show-month");
  private readonly income: Locator = this.page.locator("#report-income");
  private readonly expense: Locator = this.page.locator("#report-expense");
  private readonly difference: Locator = this.page.locator("#report-difference");
  private readonly table: Locator = this.page.locator("#report-table");
  private readonly tableRows: Locator = this.page.locator("#report-table tbody tr");
  private readonly pieChart: Locator = this.page.locator("#pie-chart");
  private readonly barChart: Locator = this.page.locator("#bar-chart");
  private readonly noTransactions: Locator = this.page.locator("#no-month-transactions");
}
