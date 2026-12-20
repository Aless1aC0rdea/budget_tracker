import { Locator, expect } from "@playwright/test";
import { Base } from "./base.po";
import { navigateTo } from "../utils/navigation.util";

export type TransactionData = {
  type: "Venit" | "Cheltuială";
  amount: string;
  date?: string; // AAAA-LL-ZZ; lipsa = valoarea implicita (azi)
  category?: string;
  description?: string;
};

/** Pagina Tranzactii (spec 3.5): lista, filtre, formular, confirmarea stergerii. */
export class Transactions extends Base {
  async open(): Promise<void> {
    await navigateTo(this.page, "/tranzactii");
  }

  async openAddForm(): Promise<void> {
    await navigateTo(this.page, "/tranzactii/adauga");
  }

  async fillForm(data: TransactionData): Promise<void> {
    await this.page.getByRole("radio", { name: data.type, exact: true }).check();
    await this.amount.fill(data.amount);
    if (data.date !== undefined) {
      await this.date.fill(data.date);
    }
    if (data.category !== undefined) {
      await this.category.selectOption({ label: data.category });
    }
    if (data.description !== undefined) {
      await this.description.fill(data.description);
    }
  }

  async clickSave(): Promise<void> {
    await this.saveButton.click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  async add(data: TransactionData): Promise<void> {
    await this.openAddForm();
    await this.fillForm(data);
    await this.clickSave();
  }

  /** Apasa „Editeaza” sau „Sterge” pe randul care contine textul dat (ex. descrierea). */
  async clickRowAction(rowText: string, action: "Editează" | "Șterge"): Promise<void> {
    await this.rows.filter({ hasText: rowText }).getByRole("link", { name: action }).click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  /** Adresa paginii de editare a tranzactiei de pe randul dat (folosita la testul de securitate). */
  async editUrlOf(rowText: string): Promise<string> {
    return (await this.rows.filter({ hasText: rowText }).getByRole("link", { name: "Editează" }).getAttribute("href"))!;
  }

  async confirmDelete(answer: "Da" | "Nu"): Promise<void> {
    await expect.soft(this.deleteQuestion).toHaveText("Sigur ștergeți tranzacția?");
    await (answer === "Da" ? this.confirmYes : this.confirmNo).click();
    await this.page.waitForURL(/\/tranzactii$/);
  }

  async filter(f: { from?: string; to?: string; category?: string; type?: "Toate" | "Venit" | "Cheltuială"; q?: string }): Promise<void> {
    await this.open();
    if (f.from !== undefined) await this.filterFrom.fill(f.from);
    if (f.to !== undefined) await this.filterTo.fill(f.to);
    if (f.category !== undefined) await this.filterCategory.selectOption({ label: f.category });
    if (f.type !== undefined) await this.filterType.selectOption({ label: f.type });
    if (f.q !== undefined) await this.filterQ.fill(f.q);
    await this.applyFilters.click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  /** Valorile din lista „Categorie” care se pot alege (spec 3.5: doar categoriile tipului ales). */
  async visibleCategoryOptions(): Promise<string[]> {
    return this.category.locator("option:not([disabled]):not([value=''])").allTextContents();
  }

  async selectType(type: "Venit" | "Cheltuială"): Promise<void> {
    await this.page.getByRole("radio", { name: type, exact: true }).check();
  }

  async assertFormDefaultState(today: string): Promise<void> {
    await expect.soft(this.page).toHaveURL(/\/tranzactii\/adauga$/);
    await expect.soft(this.page.getByRole("radio", { name: "Venit", exact: true })).not.toBeChecked();
    await expect.soft(this.page.getByRole("radio", { name: "Cheltuială", exact: true })).not.toBeChecked();
    await expect.soft(this.amount).toHaveValue("");
    // Spec 3.5: data are implicit data curenta
    await expect.soft(this.date).toHaveValue(today);
    await expect.soft(this.description).toHaveValue("");
  }

  async assertSaved(): Promise<void> {
    await expect.soft(this.page).toHaveURL(/\/tranzactii$/);
    await this.assertSuccessMessage("Tranzacția a fost salvată.");
  }

  /** Formularul nu s-a salvat: suntem tot pe formular (adaugare sau editare). */
  async assertNotSaved(): Promise<void> {
    await expect.soft(this.page).toHaveURL(/\/tranzactii(\/adauga|\/\d+\/editeaza)?$/);
    await expect.soft(this.saveButton).toBeVisible();
  }

  async assertFormValues(amount: string, description: string): Promise<void> {
    await expect.soft(this.amount).toHaveValue(amount);
    await expect.soft(this.description).toHaveValue(description);
  }

  /** Randul din lista care contine textul dat: [Data, Tip, Categorie, Descriere, Suma] */
  async assertRow(rowText: string, cells: string[]): Promise<void> {
    const row = this.rows.filter({ hasText: rowText });
    await expect.soft(row).toHaveCount(1);
    await expect.soft(row.locator("td").nth(0)).toHaveText(cells[0]);
    await expect.soft(row.locator("td").nth(1)).toHaveText(cells[1]);
    await expect.soft(row.locator("td").nth(2)).toHaveText(cells[2]);
    await expect.soft(row.locator("td").nth(3)).toHaveText(cells[3]);
    await expect.soft(row.locator("td").nth(4)).toHaveText(cells[4]);
  }

  async assertRowAbsent(rowText: string): Promise<void> {
    await expect.soft(this.rows.filter({ hasText: rowText })).toHaveCount(0);
  }

  async assertRowCount(count: number): Promise<void> {
    await expect.soft(this.rows).toHaveCount(count);
  }

  async assertDescriptions(descriptions: string[]): Promise<void> {
    await expect.soft(this.rows.locator("td:nth-child(4)")).toHaveText(descriptions);
  }

  async assertInvalidPeriod(): Promise<void> {
    await expect.soft(this.invalidPeriod).toHaveText("Perioadă invalidă");
  }

  async assertNoResults(): Promise<void> {
    await expect.soft(this.noResults).toHaveText("Nu există tranzacții pentru filtrele alese");
    await expect.soft(this.rows).toHaveCount(0);
  }

  async assertPageInfo(text: string): Promise<void> {
    await expect.soft(this.pageInfo).toHaveText(text);
  }

  private readonly rows: Locator = this.page.locator("#transactions-table tbody tr");
  private readonly amount: Locator = this.page.getByLabel("Sumă");
  private readonly date: Locator = this.page.locator("#date");
  private readonly category: Locator = this.page.locator("#category_id");
  private readonly description: Locator = this.page.getByLabel("Descriere");
  private readonly saveButton: Locator = this.page.locator("#save-transaction");
  private readonly deleteQuestion: Locator = this.page.locator("#delete-question");
  private readonly confirmYes: Locator = this.page.locator("#confirm-yes");
  private readonly confirmNo: Locator = this.page.locator("#confirm-no");
  private readonly filterFrom: Locator = this.page.locator("#filter-from");
  private readonly filterTo: Locator = this.page.locator("#filter-to");
  private readonly filterCategory: Locator = this.page.locator("#filter-category");
  private readonly filterType: Locator = this.page.locator("#filter-type");
  private readonly filterQ: Locator = this.page.locator("#filter-q");
  private readonly applyFilters: Locator = this.page.locator("#apply-filters");
  private readonly invalidPeriod: Locator = this.page.locator("#invalid-period");
  private readonly noResults: Locator = this.page.locator("#no-results");
  private readonly pageInfo: Locator = this.page.locator("#page-info");
}
